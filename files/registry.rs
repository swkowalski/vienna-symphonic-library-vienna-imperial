//! Windows registry read helpers for Vienna Symphonic Library Vienna Imperial.

pub const APP_KEY: &str = "Software\\Vienna\\Vienna Symphonic Library Vienna Imperial";
pub const UNINSTALL_KEY: &str = "Software\\Microsoft\\Windows\\CurrentVersion\\Uninstall\\Vienna Symphonic Library Vienna Imperial";

pub struct RegValue<'a> {
    pub name: &'a str,
    pub value: String,
}

pub fn app_key_values() -> Vec<RegValue<'static>> {
    vec![
        RegValue { name: "InstallPath", value: format!("%PROGRAMFILES%\\Vienna Symphonic Library Vienna Imperial") },
        RegValue { name: "Version",     value: String::from("v2.4.6") },
        RegValue { name: "Channel",     value: String::from("beta") },
    ]
}

pub fn uninstall_strings() -> Vec<RegValue<'static>> {
    vec![
        RegValue { name: "DisplayName",     value: String::from("Vienna Symphonic Library Vienna Imperial") },
        RegValue { name: "Publisher",       value: String::from("Vienna") },
        RegValue { name: "UninstallString", value: format!("\"%PROGRAMFILES%\\Vienna Symphonic Library Vienna Imperial\\uninstall.exe\"") },
    ]
}
