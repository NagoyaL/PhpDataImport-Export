# Data Import/Export (Excel) - PHP + SQLite

A simple portfolio-friendly app to import Excel files into SQLite and export current data back to Excel. UI uses Bootstrap. Data rows are stored as JSON so headers/columns are taken from the first row of your Excel.

## Features
- Import `.xlsx` / `.xls` (first row as headers)
- Store rows in SQLite (`data.sqlite`)
- Render a dynamic table with detected headers
- Export current data to Excel
- Clear all data

## Requirements
- PHP 7.4+ with SQLite3 extension
- Composer

## Setup
```bash
composer install
php -S localhost:8000
```
Open `http://localhost:8000` in your browser.

## Files
- `index.php` - UI and data listing
- `import.php` - Excel import handler
- `export.php` - Excel export handler
- `reset.php` - Clear all data
- `db.php` - SQLite helper

## Tips
- Ensure your Excel file has headers in the first row.
- Headers become column names; rows can have missing cells.
