<?php
/**
 * Class Form - membuat form HTML secara dinamis.
 *
 * Tipe field: text, email, password, date, textarea, select, radio, checkbox.
 * Atribut tambahan (parameter $attrs pada addField):
 *   required, placeholder, maxlength, rows, min, max, hint, value (nilai default)
 * Semua nilai yang dicetak di-escape dengan htmlspecialchars.
 * Validasi data tetap harus dilakukan di sisi server oleh pemanggil.
 */
class Form
{
    private $fields  = [];
    private $hidden  = [];
    private $values  = [];
    private $errors  = [];
    private $action;
    private $submit;
    private $cancelUrl  = null;
    private $cancelText = "Batal";

    private $allowedTypes = ["text", "email", "password", "date", "textarea", "select", "radio", "checkbox"];

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /** Menambah field. Tipe tidak dikenal dianggap "text". */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        if (!in_array($type, $this->allowedTypes, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attrs" => $attrs,
        ];
    }

    /** Input tersembunyi, mis. token CSRF. */
    public function addHidden($name, $value)
    {
        $this->hidden[$name] = $value;
    }

    /** Nilai isian (mis. dari $_POST atau dari database). Password tidak pernah dicetak ulang. */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    /** Pesan kesalahan per field: ["nama" => "Nama wajib diisi."] */
    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    public function setCancel($url, $text = "Batal")
    {
        $this->cancelUrl  = $url;
        $this->cancelText = $text;
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
    }

    /** Nilai terpilih: dari setValues() dulu, kalau tidak ada pakai attrs["value"]. */
    private function valueOf($field)
    {
        $name = $field["name"];
        if (array_key_exists($name, $this->values)) return $this->values[$name];
        return $field["attrs"]["value"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    /** Merakit atribut HTML dari daftar yang diizinkan (whitelist). */
    private function attrString($attrs, array $allowed)
    {
        $out = "";
        foreach ($allowed as $a) {
            if (!isset($attrs[$a]) || $attrs[$a] === false) continue;
            if ($a === "required") { $out .= " required"; continue; }
            $out .= " " . $a . '="' . $this->e($attrs[$a]) . '"';
        }
        return $out;
    }

    public function render()
    {
        $h  = '<form action="' . $this->e($this->action) . '" method="POST" class="form">';
        foreach ($this->hidden as $n => $v) {
            $h .= '<input type="hidden" name="' . $this->e($n) . '" value="' . $this->e($v) . '">';
        }

        foreach ($this->fields as $f) {
            $name  = $this->e($f["name"]);
            $id    = "f_" . $name;
            $attrs = $f["attrs"];
            $val   = $this->valueOf($f);
            $star  = !empty($attrs["required"]) ? ' <span class="wajib">*</span>' : '';

            $h .= '<div class="field"><label for="' . $id . '">' . $this->e($f["label"]) . $star . '</label>';

            switch ($f["type"]) {
                case "textarea":
                    $h .= '<textarea id="' . $id . '" name="' . $name . '"'
                        . $this->attrString($attrs, ["rows", "placeholder", "maxlength", "required"]) . '>'
                        . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    $h .= '<select id="' . $id . '" name="' . $name . '"'
                        . $this->attrString($attrs, ["required"]) . '>';
                    foreach ($f["options"] as $v => $label) {
                        $sel = ((string) $v === (string) $val) ? " selected" : "";
                        $h .= '<option value="' . $this->e($v) . '"' . $sel . '>' . $this->e($label) . '</option>';
                    }
                    $h .= '</select>';
                    break;

                case "radio":
                    $h .= '<div class="opsi-group">';
                    foreach ($f["options"] as $v => $label) {
                        $chk = ((string) $v === (string) $val) ? " checked" : "";
                        $h .= '<label class="opsi"><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $this->attrString($attrs, ["required"]) . '> '
                            . $this->e($label) . '</label>';
                    }
                    $h .= '</div>';
                    break;

                case "checkbox":
                    $dipilih = array_map("strval", (array) $val);
                    $h .= '<div class="opsi-group">';
                    foreach ($f["options"] as $v => $label) {
                        $chk = in_array((string) $v, $dipilih, true) ? " checked" : "";
                        $h .= '<label class="opsi"><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> ' . $this->e($label) . '</label>';
                    }
                    $h .= '</div>';
                    break;

                case "password":
                    // nilai password tidak pernah dicetak ulang
                    $h .= '<input type="password" id="' . $id . '" name="' . $name . '"'
                        . $this->attrString($attrs, ["placeholder", "maxlength", "required"]) . '>';
                    break;

                case "date":
                    $h .= '<input type="date" id="' . $id . '" name="' . $name . '" value="' . $this->e($val) . '"'
                        . $this->attrString($attrs, ["min", "max", "required"]) . '>';
                    break;

                case "email":
                    $h .= '<input type="email" id="' . $id . '" name="' . $name . '" value="' . $this->e($val) . '"'
                        . $this->attrString($attrs, ["placeholder", "maxlength", "required"]) . '>';
                    break;

                default:
                    $h .= '<input type="text" id="' . $id . '" name="' . $name . '" value="' . $this->e($val) . '"'
                        . $this->attrString($attrs, ["placeholder", "maxlength", "required"]) . '>';
            }

            if (!empty($attrs["hint"])) {
                $h .= '<small class="hint">' . $this->e($attrs["hint"]) . '</small>';
            }
            if (!empty($this->errors[$f["name"]])) {
                $h .= '<small class="err">' . $this->e($this->errors[$f["name"]]) . '</small>';
            }
            $h .= '</div>';
        }

        $h .= '<div class="tombol"><button type="submit" class="btn">' . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl) {
            $h .= '<a href="' . $this->e($this->cancelUrl) . '" class="btn btn-abu">' . $this->e($this->cancelText) . '</a>';
        }
        $h .= '</div></form>';
        return $h;
    }

    public function displayForm()
    {
        echo $this->render();
    }
}
