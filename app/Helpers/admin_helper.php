<?php

/** 관리자 화면 공통 도우미 */

if (! function_exists('admin_field')) {
    /**
     * 입력 항목 하나를 그린다.
     *
     * @param array $f     [name, label, type, options]
     * @param mixed $value 현재 값
     */
    function admin_field(array $f, $value = null): string
    {
        [$name, $label, $type] = $f;
        $opt   = $f[3] ?? [];
        $id    = 'f-' . preg_replace('/[^a-z0-9_]+/i', '-', $name);
        $req   = ! empty($opt['required']);
        $star  = $req ? ' <span class="req" aria-hidden="true">*</span>' : '';
        $attr  = ' id="' . $id . '" name="' . esc($name, 'attr') . '"' . ($req ? ' required' : '');
        $help  = ! empty($opt['help']) ? '<p class="help">' . esc($opt['help']) . '</p>' : '';
        $val   = old($name, $value);
        $html  = '';

        switch ($type) {
            case 'textarea':
                $html = '<textarea' . $attr . ' rows="' . ($opt['rows'] ?? 4) . '">' . esc((string) $val) . '</textarea>';
                break;

            case 'body':
                $html = '<textarea' . $attr . ' rows="' . ($opt['rows'] ?? 14) . '">' . esc((string) $val) . '</textarea>';
                break;

            case 'lines':
                $text = is_array($val) ? implode("\n", $val) : (string) $val;
                $html = '<textarea' . $attr . ' rows="' . ($opt['rows'] ?? 5) . '">' . esc($text) . '</textarea>';
                break;

            case 'date':
                $html = '<input type="date"' . $attr . ' value="' . esc((string) $val, 'attr') . '">';
                break;

            case 'number':
                $html = '<input type="number"' . $attr . ' value="' . esc((string) $val, 'attr') . '">';
                break;

            case 'bool':
                return '<div class="field field--check"><label><input type="hidden" name="' . esc($name, 'attr') . '" value="0">'
                    . '<input type="checkbox" id="' . $id . '" name="' . esc($name, 'attr') . '" value="1"' . ($val ? ' checked' : '') . '> ' . esc($label) . '</label>' . $help . '</div>';

            case 'select':
                $options = $opt['options'] ?? [];
                $html    = '<select' . $attr . '><option value="">선택</option>';
                if ($val !== null && $val !== '' && ! in_array($val, $options, true)) {
                    $options[] = $val;
                }
                foreach ($options as $o) {
                    $html .= '<option' . ((string) $val === (string) $o ? ' selected' : '') . '>' . esc($o) . '</option>';
                }
                $html .= '</select>';
                break;

            case 'image':
            case 'pdf':
                $accept  = $type === 'image' ? '.jpg,.jpeg,.png' : '.pdf';
                $current = '';
                if ($val) {
                    $current = '<p class="current">' . ($type === 'image'
                        ? '<img src="' . base_url((string) $val) . '" alt="현재 이미지">'
                        : '<a href="' . base_url((string) $val) . '" target="_blank" rel="noopener">현재 파일 열기</a>')
                        . '<label class="remove"><input type="checkbox" name="' . esc($name, 'attr') . '__remove" value="1"> 삭제</label></p>';
                }
                $html = $current . '<input type="file" id="' . $id . '" name="' . esc($name, 'attr') . '__file" accept="' . $accept . '">'
                    . '<input type="hidden" name="' . esc($name, 'attr') . '" value="' . esc((string) $val, 'attr') . '">'
                    . '<p class="help">' . ($type === 'image' ? 'JPG, PNG' : 'PDF') . ' · 최대 5MB</p>';
                break;

            default:
                $html = '<input type="text"' . $attr . ' value="' . esc((string) $val, 'attr') . '">';
        }

        return '<div class="field"><label for="' . $id . '">' . esc($label) . $star . '</label>' . $html . $help . '</div>';
    }
}

if (! function_exists('lines_to_array')) {
    /** 여러 줄 글 → 빈 줄을 뺀 배열 */
    function lines_to_array(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $text) ?: []), static fn ($l) => $l !== ''));
    }
}

if (! function_exists('pairs_to_rows')) {
    /** 「A | B | C」 줄들 → [[key1 => A, key2 => B, …], …] */
    function pairs_to_rows(?string $text, array $keys): array
    {
        $rows = [];
        foreach (lines_to_array($text) as $line) {
            $parts = array_map('trim', explode('|', $line, count($keys)));
            $row   = [];
            foreach ($keys as $n => $k) {
                $row[$k] = $parts[$n] ?? '';
            }
            $rows[] = $row;
        }

        return $rows;
    }
}

if (! function_exists('rows_to_pairs')) {
    /** pairs_to_rows 의 반대 */
    function rows_to_pairs(?array $rows, array $keys): string
    {
        return implode("\n", array_map(static fn ($r) => implode(' | ', array_map(static fn ($k) => $r[$k] ?? '', $keys)), $rows ?? []));
    }
}
