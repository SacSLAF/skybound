<?php
class Settings {
    private $database;
    private $settings_cache = [];
    private $default_settings = [];
    
    public function __construct() {
        $this->database = new Database();
        $this->loadDefaultSettings();
        $this->loadAllSettings();
    }
    
    private function loadDefaultSettings() {
        $this->default_settings = [
            // General Settings
            'site_name' => ['value' => 'Sky Bound Project', 'group' => 'general', 'type' => 'string'],
            'site_title' => ['value' => 'Sri Lanka Air Force Educational Initiative', 'group' => 'general', 'type' => 'string'],
            'timezone' => ['value' => 'Asia/Colombo', 'group' => 'general', 'type' => 'string'],
            'date_format' => ['value' => 'Y-m-d', 'group' => 'general', 'type' => 'string'],
            'records_per_page' => ['value' => '25', 'group' => 'general', 'type' => 'int'],
            'enable_registration' => ['value' => '1', 'group' => 'general', 'type' => 'bool'],
            
            // Email Settings
            'smtp_host' => ['value' => '', 'group' => 'email', 'type' => 'string'],
            'smtp_port' => ['value' => '587', 'group' => 'email', 'type' => 'int'],
            'smtp_username' => ['value' => '', 'group' => 'email', 'type' => 'string', 'is_encrypted' => true],
            'smtp_password' => ['value' => '', 'group' => 'email', 'type' => 'string', 'is_encrypted' => true],
            'smtp_encryption' => ['value' => 'tls', 'group' => 'email', 'type' => 'string'],
            'admin_email' => ['value' => 'admin@skybound.lk', 'group' => 'email', 'type' => 'string'],
            'notification_email' => ['value' => 'notifications@skybound.lk', 'group' => 'email', 'type' => 'string'],
            
            // Security Settings
            'session_timeout' => ['value' => '30', 'group' => 'security', 'type' => 'int'],
            'login_attempts' => ['value' => '5', 'group' => 'security', 'type' => 'int'],
            'password_expiry' => ['value' => '90', 'group' => 'security', 'type' => 'int'],
            'two_factor_auth' => ['value' => '0', 'group' => 'security', 'type' => 'bool'],
            'ip_whitelist' => ['value' => '', 'group' => 'security', 'type' => 'text'],
            
            // Backup Settings
            'auto_backup' => ['value' => '1', 'group' => 'backup', 'type' => 'bool'],
            'backup_frequency' => ['value' => 'daily', 'group' => 'backup', 'type' => 'string'],
            'keep_backups' => ['value' => '30', 'group' => 'backup', 'type' => 'int'],
            'backup_location' => ['value' => '../backups/', 'group' => 'backup', 'type' => 'string'],
        ];
    }
    
    private function loadAllSettings() {
        try {
            $this->database->query("SELECT setting_key, setting_value, setting_type, is_encrypted FROM system_settings");
            $settings = $this->database->resultSet();
            
            foreach ($settings as $setting) {
                $value = $setting['setting_value'];
                if ($setting['is_encrypted']) {
                    $value = $this->decrypt($value);
                }
                
                // Convert to proper type
                switch ($setting['setting_type']) {
                    case 'int':
                        $value = (int)$value;
                        break;
                    case 'bool':
                        $value = (bool)$value;
                        break;
                    case 'float':
                        $value = (float)$value;
                        break;
                    default:
                        $value = (string)$value;
                }
                
                $this->settings_cache[$setting['setting_key']] = $value;
            }
        } catch (Exception $e) {
            // Use default settings if table doesn't exist
            foreach ($this->default_settings as $key => $data) {
                $this->settings_cache[$key] = $this->convertValue($data['value'], $data['type']);
            }
        }
    }
    
    public function get($key, $default = null) {
        if (isset($this->settings_cache[$key])) {
            return $this->settings_cache[$key];
        }
        
        if (isset($this->default_settings[$key])) {
            return $this->convertValue($this->default_settings[$key]['value'], $this->default_settings[$key]['type']);
        }
        
        return $default;
    }
    
    public function getAllByGroup($group) {
        $settings = [];
        foreach ($this->settings_cache as $key => $value) {
            if (isset($this->default_settings[$key]) && $this->default_settings[$key]['group'] === $group) {
                $settings[$key] = $value;
            }
        }
        
        // Add any missing default settings for this group
        foreach ($this->default_settings as $key => $data) {
            if ($data['group'] === $group && !isset($settings[$key])) {
                $settings[$key] = $this->convertValue($data['value'], $data['type']);
            }
        }
        
        return $settings;
    }
    
    public function set($key, $value, $group = 'general', $type = 'string', $is_encrypted = false) {
        // Convert value to string for storage
        $value_to_store = (string)$value;
        
        if ($is_encrypted) {
            $value_to_store = $this->encrypt($value_to_store);
        }
        
        // Check if setting exists
        $this->database->query("SELECT id FROM system_settings WHERE setting_key = :key");
        $this->database->bind(':key', $key);
        $exists = $this->database->single();
        
        if ($exists) {
            // Update existing setting
            $this->database->query("
                UPDATE system_settings 
                SET setting_value = :value, 
                    setting_type = :type,
                    is_encrypted = :encrypted,
                    updated_at = NOW()
                WHERE setting_key = :key
            ");
        } else {
            // Insert new setting
            $this->database->query("
                INSERT INTO system_settings (setting_key, setting_value, setting_type, setting_group, is_encrypted)
                VALUES (:key, :value, :type, :group, :encrypted)
            ");
            $this->database->bind(':group', $group);
        }
        
        $this->database->bind(':key', $key);
        $this->database->bind(':value', $value_to_store);
        $this->database->bind(':type', $type);
        $this->database->bind(':encrypted', $is_encrypted ? 1 : 0);
        
        if ($this->database->execute()) {
            // Update cache
            $this->settings_cache[$key] = $this->convertValue($value, $type);
            return true;
        }
        
        return false;
    }
    
    public function setMultiple($settings, $group = 'general') {
        foreach ($settings as $key => $value) {
            $type = isset($this->default_settings[$key]) ? $this->default_settings[$key]['type'] : 'string';
            $is_encrypted = isset($this->default_settings[$key]['is_encrypted']) ? $this->default_settings[$key]['is_encrypted'] : false;
            $this->set($key, $value, $group, $type, $is_encrypted);
        }
        return true;
    }
    
    private function convertValue($value, $type) {
        switch ($type) {
            case 'int':
                return (int)$value;
            case 'bool':
                return (bool)$value;
            case 'float':
                return (float)$value;
            default:
                return (string)$value;
        }
    }
    
    private function encrypt($data) {
        // Use a simple encryption for demo purposes
        // In production, use proper encryption like openssl_encrypt
        $key = md5('skybound_system_key'); // Use a proper key from config
        $iv = substr(hash('sha256', 'skybound_iv'), 0, 16);
        return openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    }
    
    private function decrypt($data) {
        try {
            $key = md5('skybound_system_key');
            $iv = substr(hash('sha256', 'skybound_iv'), 0, 16);
            return openssl_decrypt($data, 'AES-256-CBC', $key, 0, $iv);
        } catch (Exception $e) {
            return '';
        }
    }
    
    public function initializeSettings() {
        // Insert all default settings if they don't exist
        foreach ($this->default_settings as $key => $data) {
            $this->database->query("SELECT id FROM system_settings WHERE setting_key = :key");
            $this->database->bind(':key', $key);
            if (!$this->database->single()) {
                $is_encrypted = isset($data['is_encrypted']) ? $data['is_encrypted'] : false;
                $value = $is_encrypted ? $this->encrypt($data['value']) : $data['value'];
                
                $this->database->query("
                    INSERT INTO system_settings (setting_key, setting_value, setting_type, setting_group, is_encrypted, description)
                    VALUES (:key, :value, :type, :group, :encrypted, :desc)
                ");
                
                $this->database->bind(':key', $key);
                $this->database->bind(':value', $value);
                $this->database->bind(':type', $data['type']);
                $this->database->bind(':group', $data['group']);
                $this->database->bind(':encrypted', $is_encrypted ? 1 : 0);
                $this->database->bind(':desc', ucfirst(str_replace('_', ' ', $key)));
                $this->database->execute();
            }
        }
        return true;
    }
}
?>