# Product Mockup Templates

This directory contains mockup templates for the React Native app. These templates are designed to showcase custom products with user-uploaded designs.

## Directory Structure

```
mockups/
├── cups/
│   ├── ceramic-mug-front.png
│   ├── ceramic-mug-side.png
│   ├── travel-mug-front.png
│   └── magic-mug-transform.png
├── tshirts/
│   ├── tshirt-front-male.png
│   ├── tshirt-back-male.png
│   ├── tshirt-front-female.png
│   ├── polo-shirt-front.png
│   └── hoodie-front.png
├── mobile-cases/
│   ├── iphone-case-clear.png
│   ├── samsung-case-clear.png
│   ├── case-with-design.png
│   └── case-angles.png
└── templates/
    ├── design-areas.json
    └── positioning-guide.md
```

## Usage in React Native

1. Load the appropriate mockup based on product type
2. Overlay user design using absolute positioning
3. Apply transforms for realistic perspective
4. Use design areas JSON for precise positioning

## Design Areas Configuration

Each mockup has defined design areas where user uploads should be placed:
- Front design area
- Back design area (for applicable products)
- Side areas (for mugs)
- Wrap-around areas

## File Naming Convention

- `{product-type}-{view}-{variant}.png`
- Example: `tshirt-front-male.png`
- All files are high-resolution (300 DPI minimum)
- Transparent backgrounds where applicable