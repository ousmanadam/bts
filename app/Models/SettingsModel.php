<?php
// app/Models/SettingsModel.php

require_once ROOT_PATH . '/app/Core/Model.php';

class SettingsModel extends Model {

    public function getAll() {
        $stmt = $this->db->query('SELECT setting_key, setting_value FROM Settings');
        $results = $stmt->fetchAll();
        $settings = [];
        foreach ($results as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function update($key, $value) {
        $stmt = $this->db->prepare('UPDATE Settings SET setting_value = ? WHERE setting_key = ?');
        return $stmt->execute([$value, $key]);
    }
}
