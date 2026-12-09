<?php

class Form
{
    private $action;
    private $submit;
    private $fields = [];

    public function __construct($action = "", $submit = "Simpan")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    // Menambahkan field ke dalam form
    public function addField(
        $name,
        $label,
        $type = "text",
        $options = [],
        $required = false,
        $value = null
    ) {
        // Mendukung pemanggilan lama: addField(..., pilihan, required, value)
        if (is_bool($options)) {
            $required = $options;
            $options = [];
        }

        if (!is_array($options)) {
            $options = [];
        }

        if ($required) {
            $options["required"] = true;
        }

        if ($value !== null) {
            $options["value"] = $value;
        }

        if (
            in_array($type, ["select", "radio", "checkbox"], true) &&
            !isset($options["choices"])
        ) {
            $choices = $options;
            unset($choices["value"], $choices["required"], $choices["accept"]);
            $options["choices"] = $choices;
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options
        ];
    }

    // Menampilkan form
    public function displayForm(
        $method = "POST",
        $enctype = "application/x-www-form-urlencoded"
    ) {
?>
        <form
            action="<?= htmlspecialchars($this->action, ENT_QUOTES, 'UTF-8') ?>"
            method="<?= htmlspecialchars($method, ENT_QUOTES, 'UTF-8') ?>"
            enctype="<?= htmlspecialchars($enctype, ENT_QUOTES, 'UTF-8') ?>">

            <?php foreach ($this->fields as $field): ?>

                <?php
                $name = $field["name"];
                $label = $field["label"];
                $type = $field["type"];
                $options = $field["options"];

                $value = $options["value"] ?? "";
                $required = !empty($options["required"]);
                $requiredAttr = $required ? "required" : "";
                ?>

                <div class="form-group">

                    <?php if ($type !== "hidden"): ?>
                        <label for="<?= htmlspecialchars($name) ?>">
                            <?= htmlspecialchars($label) ?>
                        </label>
                    <?php endif; ?>

                    <?php if ($type === "textarea"): ?>

                        <textarea
                            name="<?= htmlspecialchars($name) ?>"
                            id="<?= htmlspecialchars($name) ?>"
                            <?= $requiredAttr ?>><?= htmlspecialchars((string) $value) ?></textarea>

                    <?php elseif ($type === "select"): ?>
                        <select
                            name="<?= htmlspecialchars($name) ?>"
                            id="<?= htmlspecialchars($name) ?>"
                            <?= $requiredAttr ?>>
                            <?php foreach (($options["choices"] ?? []) as $key => $option): ?>
                                <option
                                    value="<?= htmlspecialchars((string) $key) ?>"
                                    <?= (string) $value === (string) $key ? "selected" : "" ?>>
                                    <?= htmlspecialchars($option) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                    <?php elseif ($type === "radio"): ?>

                        <?php foreach (($options["choices"] ?? $options) as $key => $option): ?>
                            <?php if (is_int($key)) {
                                $key = $option;
                            } ?>
                            <label class="radio-option">
                                <input
                                    type="radio"
                                    name="<?= htmlspecialchars($name) ?>"
                                    value="<?= htmlspecialchars((string) $key) ?>"
                                    <?= (string) $value === (string) $key ? "checked" : "" ?>
                                    <?= $requiredAttr ?>>
                                <?= htmlspecialchars((string) $option) ?>
                            </label>
                        <?php endforeach; ?>

                    <?php elseif ($type === "checkbox"): ?>

                        <?php
                        $values = is_array($value) ? $value : (($value !== null && $value !== "") ? [(string) $value] : []);
                        foreach (($options["choices"] ?? $options) as $key => $option):
                            if (is_int($key)) {
                                $key = $option;
                            }
                        ?>
                            <label class="checkbox-option">
                                <input
                                    type="checkbox"
                                    name="<?= htmlspecialchars($name) ?>[]"
                                    value="<?= htmlspecialchars((string) $key) ?>"
                                    <?= in_array((string) $key, array_map("strval", $values), true) ? "checked" : "" ?>>
                                <?= htmlspecialchars((string) $option) ?>
                            </label>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <input
                            type="<?= htmlspecialchars($type) ?>"
                            name="<?= htmlspecialchars($name) ?>"
                            id="<?= htmlspecialchars($name) ?>"
                            <?= $type !== "file" ? 'value="' . htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '"' : "" ?>
                            <?= isset($options["accept"]) ? 'accept="' . htmlspecialchars($options["accept"]) . '"' : "" ?>
                            <?= $requiredAttr ?>>

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

            <button type="submit">
                <?= htmlspecialchars($this->submit) ?>
            </button>

        </form>
<?php
    }
}

?>