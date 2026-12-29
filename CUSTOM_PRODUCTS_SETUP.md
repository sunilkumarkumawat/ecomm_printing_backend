# Custom Product Design System - Implementation Guide

## Overview
Complete custom product design system with admin template management and user design editor using Fabric.js.

## Features Implemented

### 1. Database Tables
- **custom_product_templates**: Admin templates (Mobile Case, T-Shirt, Mug, Photo Frame)
- **custom_product_designs**: User designs with Fabric.js data

### 2. Admin Features
- **Route**: `/admin/custom-products/templates`
- **Sidebar**: "Product Templates" menu item
- Create/Edit/Delete product templates
- Upload template images
- Configure printable area dimensions
- Set offset positions (X, Y)
- Specify fabric type

### 3. User Features
- **Route**: `/custom-products`
- **Sidebar**: "Custom Products" under Products menu
- Browse available templates
- Design editor with Fabric.js
- Upload custom images
- Canvas controls (bring to front, send to back, delete, opacity, rotation)
- Save designs as draft/completed
- View and manage saved designs

### 4. Sidebar Integration
- Admin: "Product Templates" (top-level menu)
- User: "Custom Products" (under Products submenu)
- Automatic permission assignment to admin roles

## File Structure

```
app/
├── Http/Controllers/
│   └── CustomProductController.php
├── Models/
│   ├── CustomProductTemplate.php
│   └── CustomProductDesign.php

database/
├── migrations/
│   ├── 2026_01_09_092416_create_custom_product_templates_table.php
│   ├── 2026_01_09_092736_create_custom_product_designs_table.php
│   └── 2026_01_09_094745_add_custom_product_permissions_to_roles.php
└── seeders/
    └── CustomProductSidebarSeeder.php

resources/views/
├── admin/custom-products/
│   ├── templates.blade.php
│   └── template-form.blade.php
└── custom-products/
    ├── index.blade.php
    ├── editor.blade.php
    └── my-designs.blade.php

public/uploads/
├── templates/
└── designs/
```

## Routes

### Admin Routes
```
GET    /admin/custom-products/templates              - List templates
GET    /admin/custom-products/template/create        - Create form
GET    /admin/custom-products/template/{id}/edit     - Edit form
POST   /admin/custom-products/template/store/{id?}   - Save template
DELETE /admin/custom-products/template/{id}          - Delete template
```

### User Routes
```
GET    /custom-products                              - Browse templates
GET    /custom-products/editor/{templateId}/{designId?} - Design editor
POST   /custom-products/upload-image                 - Upload image
POST   /custom-products/save-design                  - Save design
GET    /custom-products/design/{designId}            - Get design data
GET    /custom-products/my-designs                   - List user designs
DELETE /custom-products/design/{id}                  - Delete design
```

## Usage

### For Admin - Create Template

1. Go to **Product Templates** in sidebar
2. Click **Add Template**
3. Fill in:
   - Template Name (e.g., "Mobile Case")
   - Description
   - Upload template image
   - Set printable area dimensions (width x height in pixels)
   - Set offset position (X, Y from top-left)
   - Optional: Fabric type
4. Click **Create Template**

### For Users - Create Design

1. Go to **Custom Products** in sidebar
2. Select a template
3. Click **Start Designing**
4. In editor:
   - Upload your image
   - Adjust position, size, rotation, opacity
   - Use canvas controls
   - Save design
5. View saved designs in **My Designs**

## Database Schema

### custom_product_templates
```sql
- id (PK)
- name (string)
- slug (string, unique)
- description (text, nullable)
- template_image (string) - path to base image
- printable_width (integer) - pixels
- printable_height (integer) - pixels
- offset_x (integer) - pixels from left
- offset_y (integer) - pixels from top
- fabric_type (string, nullable)
- is_active (boolean)
- timestamps
```

### custom_product_designs
```sql
- id (PK)
- user_id (FK -> users)
- template_id (FK -> custom_product_templates)
- design_name (string)
- design_data (longText) - JSON from Fabric.js
- preview_image (string, nullable)
- uploaded_image (string) - user's uploaded image
- status (enum: draft, completed, archived)
- timestamps
```

## Sidebar Configuration

Sidebar entries automatically added via seeder:
- **Product Templates** (Admin) - ID stored in database
- **Custom Products** (User) - Under Products menu

Permissions automatically assigned to admin roles.

## Fabric.js Integration

Canvas features:
- Load template image as background
- Display printable area (red dashed rectangle)
- Add/manipulate user images
- Layer management (bring to front, send to back)
- Opacity and rotation controls
- Save canvas state as JSON

## File Upload Locations

- Templates: `public/uploads/templates/`
- Designs: `public/uploads/designs/`

Ensure these directories are writable:
```bash
chmod -R 755 public/uploads/
```

## Security Features

- User authorization checks on design operations
- CSRF protection on all forms
- File type validation (image only)
- File size limits (5MB max)
- User can only access/modify own designs

## Future Enhancements

1. Design preview generation
2. Product ordering integration
3. Design sharing/collaboration
4. Template variations
5. Advanced text tools
6. Color picker integration
7. Design templates library
8. Export to PDF/PNG

## Troubleshooting

### Sidebar not showing
- Check permissions assigned to user role
- Verify sidebar seeder ran successfully
- Check database for sidebar entries

### Upload not working
- Verify upload directories exist and are writable
- Check file size limits in php.ini
- Verify CSRF token in forms

### Canvas not loading
- Check Fabric.js CDN availability
- Verify template image path is correct
- Check browser console for errors

## Support

For issues or questions, check:
1. Laravel logs: `storage/logs/`
2. Browser console for JavaScript errors
3. Database for data integrity
