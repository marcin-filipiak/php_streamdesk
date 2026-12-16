<?php
/**
 * StreamDesk – JSON Editor Model
 * MIT License – Author: Marcin Filipiak
 */

class EditorModel {
    private string $jsonFile;

    public function __construct(string $file) {
        $this->jsonFile = $file;
    }

    public function loadJson(): string {
        if (!is_file($this->jsonFile)) {
            return '';
        }

        $content = file_get_contents($this->jsonFile);
        return $content === false ? '' : $content;
    }

    public function saveJson(string $content): bool {
        return file_put_contents($this->jsonFile, $content, LOCK_EX) !== false;
    }
}
