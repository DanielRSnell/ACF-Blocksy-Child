# ACF Local JSON Configuration

This directory contains ACF (Advanced Custom Fields) JSON files organized by type for better project organization and version control.

## Directory Structure

```
acf-json/
├── fields/         # Field groups (.json files)
├── post-types/     # Custom post types (.json files)  
├── taxonomies/     # Custom taxonomies (.json files)
├── option-pages/   # Options pages (.json files)
└── index.php       # Security file
```

## How It Works

The theme automatically routes ACF saves and loads based on content type:

- **Field Groups** → `acf-json/fields/`
- **Post Types** → `acf-json/post-types/`
- **Taxonomies** → `acf-json/taxonomies/`
- **Option Pages** → `acf-json/option-pages/`

## Benefits

- **Version Control**: Track changes to ACF configurations
- **Organization**: Separate different types of ACF content
- **Performance**: Faster loading than database queries
- **Deployment**: Sync configurations across environments
- **Backup**: JSON files serve as configuration backups

## Usage

1. Create/edit ACF field groups, post types, etc. in WordPress admin
2. Files are automatically saved to appropriate subdirectories
3. Files are automatically loaded on theme activation
4. Commit JSON files to version control

## File Naming

ACF automatically names files using:
- Field groups: `group_{key}.json`
- Post types: `post-type_{key}.json`
- Taxonomies: `taxonomy_{key}.json`
- Option pages: `options-page_{key}.json`

## Security

All directories contain `index.php` files to prevent direct access and directory listing.

To find out more about this setup, please visit: https://www.advancedcustomfields.com/resources/local-json/