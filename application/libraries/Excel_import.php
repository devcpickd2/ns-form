<?php defined('BASEPATH') OR exit('No direct script access allowed');
require_once(APPPATH . '../vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;

class Excel_import
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('form_validation');
    }

    // Download template: sheet "Data Import" + "Master Data"
    public function template($cfg, $filename)
    {
        $ss = new Spreadsheet();
        $s1 = $ss->getActiveSheet();
        $s1->setTitle('Data Import');
        $s2 = $ss->createSheet();
        $s2->setTitle('Master Data');

        $c = 1;
        $m = 1;
        foreach ($cfg['mapping'] as $header => $field) {
            $letter   = Coordinate::stringFromColumnIndex($c);
            $required = strpos($cfg['rules'][$field] ?? '', 'required') !== false;
            $s1->setCellValue($letter . '1', $header . ($required ? ' *' : ''));
            $s1->getColumnDimension($letter)->setWidth(20);

            if (!empty($cfg['master'][$field])) {
                $opts    = array_values($cfg['master'][$field]);
                $mLetter = Coordinate::stringFromColumnIndex($m);
                $s2->setCellValue($mLetter . '1', $header);
                foreach ($opts as $i => $v) {
                    $s2->setCellValue($mLetter . ($i + 2), $v);
                }
                $last = count($opts) + 1;

                $dv = new DataValidation();
                $dv->setType(DataValidation::TYPE_LIST);
                $dv->setAllowBlank(true);
                $dv->setShowDropDown(false); // false = panah dropdown tampil
                $dv->setShowErrorMessage(true);
                $dv->setErrorTitle('Nilai tidak valid');
                $dv->setError('Pilih dari dropdown');
                $dv->setFormula1("'Master Data'!\$$mLetter\$2:\$$mLetter\$$last");
                $s1->setDataValidation("{$letter}2:{$letter}1000", $dv);
                $m++;
            }
            $c++;
        }
        $lastCol = Coordinate::stringFromColumnIndex($c - 1);
        $s1->getStyle("A1:{$lastCol}1")->getFont()->setBold(true);

        // sheet contoh pengisian (opsional, dari $cfg['example'] dan $cfg['notes'])
        if (!empty($cfg['example'])) {
            $s3 = $ss->createSheet(1);
            $s3->setTitle('Contoh Pengisian');

            $c = 1;
            foreach ($cfg['mapping'] as $header => $field) {
                $col = Coordinate::stringFromColumnIndex($c);
                $req = strpos($cfg['rules'][$field] ?? '', 'required') !== false;
                $s3->setCellValue($col . '1', $header . ($req ? ' *' : ''));
                $s3->getColumnDimension($col)->setWidth(20);
                $c++;
            }
            $s3->getStyle("A1:{$lastCol}1")->getFont()->setBold(true);

            $r = 2;
            foreach ($cfg['example'] as $row) {
                $c = 1;
                foreach ($row as $v) {
                    $s3->setCellValue(Coordinate::stringFromColumnIndex($c) . $r, $v);
                    $c++;
                }
                $r++;
            }

            $r++;
            foreach (($cfg['notes'] ?? []) as $n) {
                $s3->setCellValue('A' . $r, $n);
                $r++;
            }
        }

        foreach (($cfg['date'] ?? []) as $f) {
            $i = array_search($f, array_values($cfg['mapping']));
            if ($i !== false) {
                $col = Coordinate::stringFromColumnIndex($i + 1);
                $s1->getStyle("{$col}2:{$col}1000")->getNumberFormat()->setFormatCode('@');
            }
        }

// baris awal di sheet "Data Import" (opsional, dari $cfg['prefill'])
        foreach (($cfg['prefill'] ?? []) as $ri => $row) {
            foreach (array_values($row) as $ci => $v) {
                $s1->setCellValue(Coordinate::stringFromColumnIndex($ci + 1) . ($ri + 2), $v);
            }
        }
        $ss->setActiveSheetIndex(0);

        ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        (new Xlsx($ss))->save('php://output');
        exit;
    }

    // Baca file, validasi per baris, insert. Return ['success','failed','errors']
    public function import($path, $cfg, $extra = [])
    {
        $res = ['success' => 0, 'failed' => 0, 'skipped' => 0, 'errors' => []];

        $ss    = IOFactory::load($path);
        $sheet = $ss->getSheetByName('Data Import') ?: $ss->getSheet(0);
        $data  = $sheet->toArray(null, true, false, false);
        if (count($data) < 2) {
            $res['errors'][] = 'File kosong.';
            return $res;
        }

        $headers = array_map(function ($h) {
            return trim(str_replace('*', '', (string) $h));
        }, array_shift($data));

    // gambar: nomor baris Excel => drawing (hanya di kolom gambar)
        $drawings = [];
        $saved    = [];
        if (!empty($cfg['image'])) {
            $header = array_search($cfg['image']['field'], $cfg['mapping']);
            $idx    = array_search($header, $headers);
            if ($idx !== false) {
                $letter = Coordinate::stringFromColumnIndex($idx + 1);
                foreach ($sheet->getDrawingCollection() as $d) {
                    [$col, $row] = Coordinate::coordinateFromString($d->getCoordinates());
                    if ($col === $letter) $drawings[(int) $row] = $d;
                }
            }
        }

    // 1. petakan tiap baris Excel ke field
        $items = [];
        $last  = [];
        foreach ($data as $i => $row) {
            $line = $i + 2;
            if (empty(array_filter($row, function ($v) { return $v !== null && $v !== ''; })) && !isset($drawings[$line])) {
                continue;
            }

            $r = [];
            foreach ($cfg['mapping'] as $header => $field) {
                $idx = array_search($header, $headers);
                if ($idx !== false && isset($row[$idx]) && $row[$idx] !== '') {
                    $r[$field] = is_string($row[$idx]) ? trim($row[$idx]) : $row[$idx];
                }
            }

        // tanggal/jam serial Excel -> teks
            foreach (($cfg['date'] ?? []) as $f) {
                if (!isset($r[$f])) continue;
                if (is_numeric($r[$f])) {
                    $r[$f] = Date::excelToDateTimeObject($r[$f])->format('Y-m-d');
                } elseif (preg_match('#^(\d{1,2})[-/ ](\d{1,2})[-/ ](\d{4})$#', $r[$f], $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                    $r[$f] = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
                }
            }
            foreach (($cfg['time'] ?? []) as $f) {
                if (isset($r[$f]) && is_numeric($r[$f])) {
                    $r[$f] = Date::excelToDateTimeObject($r[$f])->format('H:i');
                }
            }

// kolom yang boleh dikosongkan: ikut nilai baris di atasnya
            foreach (($cfg['fill_down'] ?? []) as $f) {
                if (isset($r[$f])) {
                    $last[$f] = $r[$f];
                } elseif (isset($last[$f])) {
                    $r[$f] = $last[$f];
                }
            }
            
            $items[] = ['line' => $line, 'r' => $r];
        }

    // 2. opsional: gabungkan beberapa baris Excel (kunci sama) jadi satu data
        if (!empty($cfg['group'])) {
            $groups = [];
            foreach ($items as $it) {
                $key = implode('|', array_map(function ($f) use ($it) {
                    return $it['r'][$f] ?? '';
                }, $cfg['group']));
                if (!isset($groups[$key])) $groups[$key] = ['line' => $it['line'], 'rows' => []];
                $groups[$key]['rows'][] = $it['r'];
            }
            $items = [];
            foreach ($groups as $g) {
                $items[] = ['line' => $g['line'], 'r' => call_user_func($cfg['combine'], $g['rows'])];
            }
        }

        $this->CI->db->trans_start();

        foreach ($items as $it) {
            $line = $it['line'];
            $r    = $it['r'];

            if (!empty($cfg['transform'])) {
                $r = call_user_func($cfg['transform'], $r);
            }

        // transform/combine boleh menolak baris lewat $r['_error']
            if (!empty($r['_error'])) {
                $res['failed']++;
                $res['errors'][] = "Baris $line: " . $r['_error'];
                continue;
            }

            $r = array_merge($r, $extra);

            $this->CI->form_validation->reset_validation();
            $this->CI->form_validation->set_data($r);
            foreach ($cfg['rules'] as $field => $rule) {
                $this->CI->form_validation->set_rules($field, $field, $rule);
            }
            if ($this->CI->form_validation->run() === FALSE) {
                $res['failed']++;
                $res['errors'][] = "Baris $line: " . strip_tags(implode(' ', $this->CI->form_validation->error_array()));
                continue;
            }

            if (!empty($cfg['exists']) && call_user_func($cfg['exists'], $r)) {
                $res['skipped']++;
                continue;
            }

            foreach (($cfg['drop'] ?? []) as $f) { unset($r[$f]); }

        // simpan gambar hanya untuk baris yang benar-benar diinsert
            $file = '';
            if (!empty($cfg['image'])) {
                $file = isset($drawings[$line]) ? $this->save_image($drawings[$line], $cfg['image']['dir']) : '';
                $r[$cfg['image']['field']] = $file;
            }

            if ($this->CI->db->insert($cfg['table'], $r)) {
                $res['success']++;
                if ($file !== '') $saved[] = $file;
            } else {
                $res['failed']++;
                $res['errors'][] = "Baris $line: " . $this->CI->db->error()['message'];
                if ($file !== '') @unlink($cfg['image']['dir'] . $file);
            }
        }

        $this->CI->db->trans_complete();
        if ($res['success'] + $res['failed'] + $res['skipped'] === 0) {
            $res['errors'][] = 'Sheet "Data Import" kosong. Cek apakah data terisi di sheet "Contoh Pengisian", pindahkan ke "Data Import", lalu simpan.';
        }
        if ($this->CI->db->trans_status() === FALSE) {
            $res['success'] = 0;
            $res['errors'][] = 'Gagal menyimpan ke database, semua baris dibatalkan.';
            foreach ($saved as $f) { @unlink($cfg['image']['dir'] . $f); }
        }
        return $res;
    }

// simpan gambar dari Excel: resize maks 800px, jpg kualitas 70, nama acak
    private function save_image($d, $dir)
    {
        $img = ($d instanceof MemoryDrawing)
        ? $d->getImageResource()
        : @imagecreatefromstring((string) @file_get_contents($d->getPath()));
        if (!$img) return '';

        $w = imagesx($img);
        $h = imagesy($img);
        $s = min(1, 800 / max($w, $h));
        $nw = max(1, (int) round($w * $s));
        $nh = max(1, (int) round($h * $s));

        $out = imagecreatetruecolor($nw, $nh);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $name = md5(uniqid('', true)) . '.jpg';
        return imagejpeg($out, $dir . $name, 70) ? $name : '';
    }
}