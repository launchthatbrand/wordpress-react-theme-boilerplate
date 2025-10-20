# 🚀 Quick Start Guide

Get up and running with Theme Boilerplate in 5 minutes!

## ⚡ Installation (2 minutes)

```bash
# Navigate to theme directory
cd /Users/desmondtatilian/Local\ Sites/mediasync/app/public/wp-content/themes/theme-boilerplate

# Install dependencies
composer install && npm install
```

## 🎨 Activate Theme (30 seconds)

1. Go to **WordPress Admin** → **Appearance** → **Themes**
2. Find "**Theme Boilerplate**"
3. Click "**Activate**"

## 💻 Start Development (30 seconds)

```bash
# Start both Vite dev servers (HMR enabled)
npm run dev
```

You'll see:
```
VITE v5.0.5  ready in 234 ms

➜  Local:   http://localhost:5173/    (Public)
➜  Local:   http://localhost:5174/    (Dashboard)
```

## 📄 Create Your First Dashboard Page (1 minute)

1. **WordPress Admin** → **Pages** → **Add New**

2. **Page Details**:
   - Title: `My Dashboard`
   - Content: Leave empty (React will handle it)

3. **Page Attributes** (right sidebar):
   - Template: Select "**Dashboard (React SPA)**"

4. Click "**Publish**"

5. **Visit**: `http://localhost:8881/my-dashboard`

You should see the React dashboard! 🎉

## 🧪 Test Everything Works

### Public Pages
1. Visit your homepage: `http://localhost:8881`
2. Should see Tailwind styling ✅
3. Mobile menu should work ✅

### Dashboard Page
1. Visit: `http://localhost:8881/my-dashboard`
2. Should redirect to `/my-dashboard/overview` ✅
3. Should see dashboard with sidebar ✅
4. Try clicking nav links ✅
5. No page reloads! ✅

### Hot Module Replacement (HMR)
1. Open `src/dashboard/routes/Overview.jsx` in your editor
2. Change some text
3. Save the file
4. Browser **auto-updates** without refresh! ✅

## 🎯 What You Have Now

```
✅ Fully functional WordPress theme
✅ React SPA dashboard with routing
✅ Vite HMR for instant updates
✅ Tailwind CSS + Shadcn UI
✅ TypeScript support
✅ Production-ready build system
```

## 📖 Next Steps

### Add More Dashboard Routes

**1. Create route component**: `src/dashboard/routes/Projects.jsx`

```jsx
export default function Projects() {
  return (
    <div>
      <h1 className="text-3xl font-bold mb-4">Projects</h1>
      <p>Your projects will appear here...</p>
    </div>
  );
}
```

**2. Add to router**: `src/dashboard/App.jsx`

```jsx
import Projects from "./routes/Projects";

// In Routes:
<Route path="/projects" element={<Projects />} />
```

**3. Add navigation**: `src/dashboard/layouts/DashboardLayoutSidebar.jsx`

```jsx
<Link to="/projects">Projects</Link>
```

**4. Visit**: `http://localhost:8881/my-dashboard/projects`

### Add REST API Endpoint

**File**: `includes/Core/Theme.php`

```php
public function rest_api_init() {
    // Add this inside the existing method
    register_rest_route(
        THEME_BOILERPLATE_ROUTE_PREFIX,
        '/projects',
        array(
            'methods' => 'GET',
            'callback' => array($this, 'get_projects'),
            'permission_callback' => 'is_user_logged_in',
        )
    );
}

public function get_projects() {
    return array(
        'projects' => array(
            array('id' => 1, 'name' => 'Project 1'),
            array('id' => 2, 'name' => 'Project 2'),
        ),
    );
}
```

### Fetch Data in React

```jsx
import { useQuery } from '@tanstack/react-query';

export default function Projects() {
  const { data, isLoading } = useQuery({
    queryKey: ['projects'],
    queryFn: async () => {
      const response = await fetch(
        window.themeBoilerplateData.restUrl + 'projects',
        {
          headers: {
            'X-WP-Nonce': window.themeBoilerplateData.nonce,
          },
        }
      );
      return response.json();
    },
  });

  if (isLoading) return <div>Loading...</div>;

  return (
    <div>
      <h1>Projects</h1>
      {data.projects.map((project) => (
        <div key={project.id}>{project.name}</div>
      ))}
    </div>
  );
}
```

### Add Shadcn UI Components

```bash
# Add any component you need
npx shadcn-ui@latest add button
npx shadcn-ui@latest add card
npx shadcn-ui@latest add dialog
npx shadcn-ui@latest add table
npx shadcn-ui@latest add form
```

Then use them:

```jsx
import { Button } from "@/components/ui/button";
import { Card } from "@/components/ui/card";

<Card>
  <Button>Click me</Button>
</Card>
```

## 🏗️ Build for Production

```bash
# Build optimized bundles
npm run build

# Assets will be in:
# - assets/public/dist/
# - assets/dashboard/dist/
```

## 🐛 Troubleshooting

### Vite not connecting?
- Check ports 5173 and 5174 are not in use
- Try `npm run dev:public` and `npm run dev:dashboard` separately

### Assets not loading?
- Run `npm run build` to generate production assets
- Clear WordPress cache
- Check browser console for errors

### Dashboard blank?
- Ensure you're logged in to WordPress
- Check console for JavaScript errors
- Verify template is selected in page attributes

### HMR not working?
- Check Vite dev server is running
- Clear browser cache
- Hard refresh: Cmd+Shift+R (Mac) or Ctrl+Shift+R (Windows)

## 📚 Learn More

- **README.md** - Complete documentation
- **STRUCTURE.md** - Architecture deep dive
- **Code comments** - Inline documentation

## 💬 Tips

1. **Keep Vite running** during development for HMR
2. **Use React DevTools** for debugging
3. **Check WordPress debug.log** for PHP errors
4. **Use browser console** for JavaScript errors
5. **Commit often** - Your work is valuable!

## 🎉 You're Ready!

You now have everything you need to build a modern WordPress dashboard application!

Start coding and enjoy the instant feedback from HMR! 🚀

---

**Questions?** Check the detailed [README.md](./README.md) and [STRUCTURE.md](./STRUCTURE.md)

