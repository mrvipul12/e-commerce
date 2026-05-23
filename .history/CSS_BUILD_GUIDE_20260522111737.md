# CSS Build Instructions

## Problem
The CSS is not loading because **Tailwind CSS hasn't been compiled yet**.

## Solution: Run these commands in your terminal (or use the batch files)

### Option 1: Using Windows CMD/PowerShell
```bash
cd c:\xampp\htdocs\Vipul\ecommerce-payments

# Step 1: Install NPM dependencies
npm install

# Step 2: Build CSS
npm run build

# Step 3: (Optional) For development with auto-rebuild
npm run dev
```

### Option 2: Double-click the batch file
Simply double-click: `setup-and-build.bat` in the project root folder.

This will:
1. ✅ Install all NPM dependencies
2. ✅ Compile Tailwind CSS
3. ✅ Build the project

## After Building

1. **Clear browser cache** (Ctrl+Shift+Delete or Cmd+Shift+Delete)
2. **Hard refresh** the page (Ctrl+F5 or Cmd+Shift+R)
3. You should now see all the Tailwind CSS styles working!

## What's Built?
- `public/build/assets/app.css` - All Tailwind styles
- `public/build/assets/app.js` - JavaScript bundle
- `public/build/manifest.json` - Asset manifest

## For Development
To make CSS changes automatically rebuild during development:
```bash
npm run dev
```
This keeps Vite running and rebuilds on every file change.

## Troubleshooting
- If `npm install` fails, make sure Node.js is installed: https://nodejs.org
- If you still don't see CSS, check browser DevTools → Network → Check if CSS file loads
- Make sure you're not using a cached version (hard refresh: Ctrl+Shift+Delete then Ctrl+F5)
