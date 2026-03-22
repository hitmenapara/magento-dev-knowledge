# Theme Setup Guide (Tailwind CSS)

## Theme Installation

Add your custom theme inside the Magento directory:

```
app/design/frontend/Vendor/themename
```

---

## Install Tailwind CSS

Navigate to your theme root directory and run:

```
npm install tailwindcss @tailwindcss/postcss postcss
```

---

## Build Tailwind CSS

Run the following command to generate the CSS file:

```
npx @tailwindcss/cli -i ./src/input.css -o ./web/css/output.css --watch
```

---

## Tailwind Input File

Create a file at:

```
src/input.css
```

Add the following content:

```
@tailwind base;
@tailwind components;
@tailwind utilities;
```

---

## Notes

* Ensure **Node.js** and **npm** are installed.
* The `--watch` flag automatically rebuilds CSS on file changes.
* Output CSS will be generated at:

```
web/css/output.css
```

---

## Optional (Production Build)

For production (without watch mode):

```
npx @tailwindcss/cli -i ./src/input.css -o ./web/css/output.css --minify
```