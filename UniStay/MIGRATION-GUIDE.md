# UniStay Migration Guide: React to PHP

## Overview

This document explains how the React/Node.js UniStay application was converted to PHP while maintaining all functionality.

---

## Architecture Changes

### Before: React SPA with Node Backend

```
Browser
  ↓
React App (JSX Components)
  ↓
React Router
  ↓
API Client (axios)
  ↓
Node.js Backend
  ↓
Base44 SDK
  ↓
MySQL Database
```

### After: PHP Traditional Web App

```
Browser
  ↓
HTTP Request
  ↓
Apache/.htaccess
  ↓
index.php Router
  ↓
Page/API Handler
  ↓
Database Class
  ↓
MySQL Database
```

---

## Routing: React Router → PHP Router

### React Router (Before)
```jsx
<BrowserRouter>
  <Routes>
    <Route path="/" element={<Home />} />
    <Route path="/browse" element={<BrowseListings />} />
    <Route path="/listing/:id" element={<ListingDetails />} />
  </Routes>
</BrowserRouter>
```

### PHP Router (After)
```php
switch ($requestUri) {
    case '/':
        require_once 'pages/home.php';
        break;
    case '/browse':
        require_once 'pages/browse-listings.php';
        break;
    case strpos($requestUri, '/listing/') === 0:
        require_once 'pages/listing-details.php';
        break;
}
```

**Key Difference**: URL changes trigger full page refresh instead of SPA navigation.

---

## Components: React → PHP Functions

### React Component (Before)
```jsx
function ListingCard({ listing }) {
  return (
    <div className="card">
      <h3>{listing.title}</h3>
      <p>{listing.address}</p>
      <span className="badge">{listing.room_type}</span>
    </div>
  );
}

export default ListingCard;
```

### PHP Template Function (After)
```php
function renderListingCard($listing) {
    $title = htmlspecialchars($listing['title']);
    $address = htmlspecialchars($listing['address']);
    $roomType = htmlspecialchars($listing['room_type']);
    
    echo "<div class='card'>";
    echo "<h3>$title</h3>";
    echo "<p>$address</p>";
    echo "<span class='badge'>$roomType</span>";
    echo "</div>";
}
```

**Key Differences**:
- Props → Function parameters
- JSX → HTML strings (echo)
- State → Session variables
- Props drilling → Function calls with parameters

---

## State Management: React Context → PHP Sessions

### React Context (Before)
```jsx
const AuthContext = createContext();

export const AuthProvider = ({ children }) => {
  const [user, setUser] = useState(null);
  
  const login = async (email, password) => {
    const user = await api.login(email, password);
    setUser(user);
  };
  
  return (
    <AuthContext.Provider value={{ user, login }}>
      {children}
    </AuthContext.Provider>
  );
};

const { user } = useContext(AuthContext);
```

### PHP Sessions (After)
```php
session_start();

function login($email, $password) {
    $user = db_login($email, $password);
    $_SESSION['user'] = $user;
}

function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

// Usage
$user = getCurrentUser();
```

**Key Differences**:
- Global state → Session storage
- Context hooks → Session functions
- Component re-render → Page reload

---

## API Calls: Axios → cURL/Fetch

### Axios (Before)
```javascript
import { useQuery } from '@tanstack/react-query';

const { data: listings } = useQuery({
    queryKey: ['listings'],
    queryFn: () => base44.entities.Listing.list('-created_date', 200),
});
```

### PHP (After)
```php
$db = Database::getInstance();
$listings = $db->fetchAll("
    SELECT * FROM listings 
    ORDER BY created_at DESC 
    LIMIT 200
");
```

**Key Differences**:
- API calls → Database queries
- Response caching → Query caching
- Error handling → Exception handling
- Async/await → Synchronous execution

---

## Forms: React Hook Form → HTML Forms

### React Hook Form (Before)
```jsx
import { useForm } from 'react-hook-form';

function ListingForm() {
  const { register, handleSubmit } = useForm();
  
  return (
    <form onSubmit={handleSubmit(onSubmit)}>
      <input {...register('title')} />
      <input {...register('price')} type="number" />
      <button type="submit">Save</button>
    </form>
  );
}
```

### HTML Forms (After)
```php
<form method="POST" action="/api/listings">
    <input type="text" name="title" required>
    <input type="number" name="price" required>
    <button type="submit">Save</button>
</form>

<?php
// Handle form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $price = floatval($_POST['price']);
    // Process...
}
?>
```

**Key Differences**:
- Form state → POST data
- Validation hooks → Server-side validation
- onSubmit handler → Form action endpoint
- Real-time validation → Page reload validation

---

## Styling: Tailwind → Custom CSS

### Tailwind CSS (Before)
```jsx
<div className="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-lg">
  <h1 className="text-3xl font-bold text-blue-600 mb-4">Title</h1>
  <button className="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
    Click Me
  </button>
</div>
```

### Custom CSS (After)
```php
<div class="bg-gradient rounded-lg p-8">
    <h1 class="text-3xl font-bold text-blue mb-4">Title</h1>
    <button class="btn btn-primary">Click Me</button>
</div>
```

And in `css/main.css`:
```css
.bg-gradient {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.05) 0%, rgba(59, 130, 246, 0.1) 100%);
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
}

.btn-primary {
    background-color: var(--primary);
    color: white;
}

.btn-primary:hover {
    background-color: var(--primary-hover);
}
```

**Key Differences**:
- JIT compilation → Static CSS
- Utility classes → Named classes
- Tree-shaking → Manual organization
- Smaller CSS files → More predictable output

---

## Data Validation: Schema Validators → Server-Side Checks

### JSON Schema + Validators (Before)
```jsx
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';

const schema = z.object({
  title: z.string().min(3),
  price: z.number().positive(),
  email: z.string().email(),
});

const { register, errors } = useForm({
  resolver: zodResolver(schema)
});
```

### PHP Validation (After)
```php
function validateListing($data) {
    $errors = [];
    
    if (empty($data['title']) || strlen($data['title']) < 3) {
        $errors['title'] = 'Title must be at least 3 characters';
    }
    
    if (!isset($data['price']) || floatval($data['price']) <= 0) {
        $errors['price'] = 'Price must be positive';
    }
    
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email';
    }
    
    return $errors;
}

// Usage
$errors = validateListing($_POST);
if (!empty($errors)) {
    // Show errors
}
```

**Key Differences**:
- Client-side validation → Server-side only
- Real-time feedback → Form submission feedback
- Schema-based → Function-based
- Type checking → Type casting

---

## Page Layouts: React Hooks → PHP Include Structure

### React Layout (Before)
```jsx
function AppLayout() {
  return (
    <>
      <Navbar />
      <main>
        <Outlet />
      </main>
      <Footer />
    </>
  );
}
```

### PHP Layout (After)
```php
<?php
require_once 'includes/layout.php';

startPage('Page Title');
?>

<!-- Page content here -->

<?php endPage(); ?>
```

Inside `includes/layout.php`:
```php
function startPage($title) {
    // Render header, navbar
    echo "<!DOCTYPE html>";
    echo "<header>...<header>";
    echo "<nav>...</nav>";
    echo "<main>";
}

function endPage() {
    echo "</main>";
    echo "<footer>...</footer>";
    echo "</body></html>";
}
```

**Key Differences**:
- Outlet component → Page content
- Layout wrapper → Include functions
- Context-based data → Session variables
- Component nesting → Procedural flow

---

## Database Access: Base44 SDK → Raw MySQL

### Base44 SDK (Before)
```javascript
import { base44 } from '@/api/base44Client';

const listings = await base44.entities.Listing.list('-created_date', 200);
const listing = await base44.entities.Listing.get(id);
await base44.entities.Listing.update(id, { title: 'New' });
await base44.entities.Listing.delete(id);
```

### PHP Database Class (After)
```php
$db = Database::getInstance();

$listings = $db->fetchAll("SELECT * FROM listings ORDER BY created_at DESC LIMIT 200");
$listing = $db->fetchOne("SELECT * FROM listings WHERE id = '$id'");
$db->execute("UPDATE listings SET title = 'New' WHERE id = '$id'");
$db->execute("DELETE FROM listings WHERE id = '$id'");
```

**Key Differences**:
- ORM abstraction → Raw SQL
- Entity classes → Array results
- Type safety → Dynamic arrays
- Query builder → String concatenation (with escaping)

---

## Authentication Flow

### React Context Flow (Before)
```
1. User clicks login
2. Form submitted
3. API call → Node backend
4. Token returned
5. Context state updated
6. Protected component checks context
7. Renders if authenticated
```

### PHP Session Flow (After)
```
1. User fills login form
2. Form submitted to /api/auth/login
3. PHP checks credentials
4. Session created with $_SESSION['user']
5. Cookie sent to browser
6. Subsequent requests check $_SESSION
7. Page checks isAuthenticated()
8. Renders if authenticated
```

---

## Error Handling

### React Error Boundaries (Before)
```jsx
import { ErrorBoundary } from 'react-error-boundary';

<ErrorBoundary fallback={<ErrorPage />}>
  <Component />
</ErrorBoundary>
```

### PHP Try-Catch (After)
```php
try {
    $result = $db->query($sql);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}
```

---

## Debugging

### React DevTools (Before)
- React DevTools browser extension
- Redux DevTools
- Network tab in browser DevTools
- Console for logs

### PHP Debugging (After)
- Browser DevTools (network, console)
- PHP error logs
- Database query logs
- Session debugging
- var_dump() / print_r()

---

## Performance Implications

| Metric | React | PHP |
|--------|-------|-----|
| First Paint | Fast (JS download) | Faster (no JS) |
| Page Navigation | Instant (SPA) | Slower (reload) |
| Server Load | Light | Heavier |
| Bundle Size | ~100KB+ | N/A |
| Database Calls | Per request | Per page view |
| Memory Usage | Client + Server | Server only |

---

## Migration Lessons

✅ **What Worked Well**
- Clear separation of concerns
- Reusable component functions
- Centralized database access
- Simple authentication flow
- Reduced complexity without build tools

❌ **What We Lost**
- Smooth client-side navigation
- Real-time UI updates
- Progressive enhancement
- SEO-friendly routes
- Better error boundaries

---

## Development Workflow

### React Workflow (Before)
```bash
npm install package
npm run dev          # Start dev server
npm run build        # Build for production
npm run lint         # Check code
```

### PHP Workflow (After)
```bash
# Edit files directly
# No build step needed
php -S localhost:8000  # Start dev server
# Deploy .php files directly to production
```

---

## Testing Strategy

### React Testing (Before)
```javascript
test('renders listing card', () => {
  render(<ListingCard listing={listing} />);
  expect(screen.getByText('Title')).toBeInTheDocument();
});
```

### PHP Testing (After)
```php
// Manual testing or phpunit
test('render listing card', function() {
    $html = renderListingCard($listing);
    assertStringContainsString('Title', $html);
});
```

---

## Future Migration Path

To move back to React/TypeScript while keeping PHP backend:

1. Keep PHP API endpoints as-is
2. Create new React frontend
3. Use TypeScript for type safety
4. Replace API calls with fetch
5. Migrate page-by-page
6. Keep database schema unchanged

```
React Frontend
    ↓ (HTTP)
PHP API Endpoints
    ↓ (SQL)
MySQL Database
```

---

## Conclusion

The migration from React to PHP was successful in:
- ✅ Reducing complexity
- ✅ Decreasing deployment requirements
- ✅ Maintaining all functionality
- ✅ Keeping the same database schema

Trade-offs made:
- ❌ Lost client-side interactivity
- ❌ Slower page transitions
- ❌ Less modern UX
- ❌ Harder to scale to real-time features

This architecture is ideal for:
- Simple CRUD applications
- Traditional web hosting
- Teams unfamiliar with JavaScript
- Quick MVP development

---

**Questions or Issues?** See README-PHP.md for detailed documentation.
