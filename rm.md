# Laravel Complete Guide (Basics to Advanced)

## 1. What is Laravel?

Laravel is a PHP web application framework that follows the MVC (Model-View-Controller) architecture. It is designed for clean code, scalability, and rapid development.

### Why Use Laravel?

* Clean and readable syntax
* Built-in authentication & security (CSRF, hashing)
* Powerful ORM (Eloquent)
* MVC architecture (separation of concerns)
* Routing system
* Blade templating engine
* Large ecosystem (queues, jobs, APIs, etc.)

---

## 2. Types of Laravel Usage

### 2.1 Traditional Laravel (Blade)

* Uses Blade templates
* Server-side rendering

### 2.2 Laravel API (Backend Only)

* Laravel used as REST API

### 2.3 Laravel + SPA

* React / Vue frontend + Laravel backend

### 2.4 Full Stack (Livewire / Inertia)

* Reactive UI without full API

---

## 3. Folder Structure

```
app/
 ├── Http/
 │    ├── Controllers/
 │    ├── Middleware/
 │
 ├── Models/

routes/
resources/views/
database/
public/
config/
vendor/
```

---

## 4. MVC Architecture

### Model

Handles database logic

### View

Handles UI

### Controller

Handles business logic

---

## 5. MVC Flow

1. Route
2. Controller
3. Model
4. View

---

## 6. CSRF & Pagination Guide

## 1. CSRF (Cross-Site Request Forgery)

### What is CSRF?

CSRF (Cross-Site Request Forgery) is a type of attack where a malicious website tricks a user into performing actions on another website where they are authenticated.

### How Laravel Handles CSRF

Laravel automatically protects your application against CSRF attacks using tokens.

### Using @csrf in Blade

When creating forms in Laravel Blade, you must include the CSRF token:

```php
<form method="POST" action="/submit">
    @csrf
    <input type="text" name="name">
    <button type="submit">Submit</button>
</form>
```

### What @csrf Does

* Generates a hidden input field
* Sends a token with the request
* Laravel verifies the token before processing

Generated HTML:

```html
<input type="hidden" name="_token" value="random_token_here">
```

### CSRF Middleware

Laravel uses middleware:

```
App\Http\Middleware\VerifyCsrfToken
```

This middleware validates every POST, PUT, PATCH, DELETE request.

### Excluding Routes from CSRF

```php
protected $except = [
    'webhook/*',
];
```

⚠️ Use carefully — only for trusted endpoints like payment gateways.

---

## 2. Laravel Pagination

Laravel provides 3 main pagination methods:

1. paginate()
2. simplePaginate()
3. cursorPaginate()

---

## 2.1 paginate()

### Definition

Full pagination with total count and page numbers.

### Example

```php
$users = User::paginate(10);
```

### Features

* Total records count
* Page numbers
* Last page info
* More queries (slightly slower)

### Blade View

```php
{{ $users->links() }}
```

### SQL Behavior

* Runs COUNT query
* Runs data query

---

## 2.2 simplePaginate()

### Definition

Lightweight pagination without total count.

### Example

```php
$users = User::simplePaginate(10);
```

### Features

* No total count query
* Faster than paginate()
* Only Next / Previous buttons

### Blade View

```php
{{ $users->links() }}
```

### When to Use

* Large datasets
* When total pages are not required

---

## 2.3 cursorPaginate()

### Definition

Efficient pagination using cursor instead of offset.

### Example

```php
$users = User::orderBy('id')->cursorPaginate(10);
```

### Features

* Best performance for large datasets
* No OFFSET (avoids slow queries)
* Uses "cursor" instead of page number

### URL Example

```
/users?cursor=eyJpZCI6MTAsIl9wb2ludHNUb05leHRJdGVtcyI6dHJ1ZX0
```

### Requirements

* Must use orderBy()
* Ordered column must be unique (recommended)

### Blade View

```php
{{ $users->links() }}
```

---

## 3. Comparison Table

| Feature      | paginate()        | simplePaginate() | cursorPaginate() |
| ------------ | ----------------- | ---------------- | ---------------- |
| Total Count  | Yes               | No               | No               |
| Page Numbers | Yes               | No               | No               |
| Performance  | Medium            | Fast             | Very Fast        |
| Uses OFFSET  | Yes               | Yes              | No               |
| Best For     | Small/Medium Data | Large Data       | Very Large Data  |

---

## 4. Best Practices

* Use paginate() for admin panels or reports
* Use simplePaginate() for APIs or large tables
* Use cursorPaginate() for infinite scroll or very large datasets

---

## 5. API Pagination Example

```php
return User::paginate(10);
```

Response:

```json
{
  "current_page": 1,
  "data": [],
  "last_page": 10,
  "total": 100
}
```

---

## 6. Customizing Pagination View

```php
{{ $users->links('pagination::bootstrap-5') }}
```

---

## 7. Summary

* @csrf protects forms from CSRF attacks
* paginate() = full data + page numbers
* simplePaginate() = faster, no total count
* cursorPaginate() = best performance for large datasets

---

## 8. Quick Interview Points

* CSRF token is stored in session
* Verified via middleware
* cursor pagination avoids OFFSET performance issues
* paginate runs COUNT query

---

✅ This guide covers both security and performance aspects in Laravel.

---

## 9. Laravel Joins (Query Builder & Eloquent)

Joins are used to fetch related data from multiple tables in a single query.

### 9.1 Inner Join

Returns matching records from both tables.

```php
$users = DB::table('users')
    ->join('orders', 'users.id', '=', 'orders.user_id')
    ->select('users.name', 'orders.total')
    ->get();
```

### 9.2 Left Join

Returns all records from left table and matching from right.

```php
$users = DB::table('users')
    ->leftJoin('orders', 'users.id', '=', 'orders.user_id')
    ->select('users.name', 'orders.total')
    ->get();
```

### 9.3 Right Join

```php
$users = DB::table('users')
    ->rightJoin('orders', 'users.id', '=', 'orders.user_id')
    ->select('users.name', 'orders.total')
    ->get();
```

### 9.4 Multiple Joins

```php
$results = DB::table('users')
    ->join('orders', 'users.id', '=', 'orders.user_id')
    ->join('payments', 'orders.id', '=', 'payments.order_id')
    ->select('users.name', 'orders.total', 'payments.status')
    ->get();
```

---

## 9.5 Join with Pagination

You can combine joins with pagination easily:

```php
$users = DB::table('users')
    ->join('orders', 'users.id', '=', 'orders.user_id')
    ->select('users.name', 'orders.total')
    ->paginate(10);
```

### Important Notes

* paginate() will run COUNT query on joined data
* Use groupBy() if duplicate rows appear

```php
$users = DB::table('users')
    ->join('orders', 'users.id', '=', 'orders.user_id')
    ->select('users.id', 'users.name')
    ->groupBy('users.id', 'users.name')
    ->paginate(10);
```

---

## 9.6 Eloquent Relationships (Better Alternative)

Instead of joins, Laravel recommends relationships.

### Example: User hasMany Orders

User Model:

```php
public function orders()
{
    return $this->hasMany(Order::class);
}
```

### Fetch with Eager Loading

```php
$users = User::with('orders')->paginate(10);
```

### Advantage

* Cleaner code
* Avoids manual joins
* Prevents N+1 query issue (with eager loading)

---

## 9.7 When to Use Joins vs Eloquent

| Use Case              | Recommended Approach   |
| --------------------- | ---------------------- |
| Simple relation fetch | Eloquent               |
| Complex reporting     | Joins                  |
| Large datasets        | Joins + cursorPaginate |
| Performance critical  | Joins                  |

---

## 10. Final Summary

* Use joins for complex queries and reporting
* Combine joins with paginate() carefully (watch duplicates)
* Prefer Eloquent relationships for readability
* Use cursorPaginate() with joins for very large datasets

---

✅ Now your topic includes:

* CSRF Security
* Pagination (All Types)
* Joins with Real Examples

---

## 11. Controller Example (Query Builder vs Raw SQL)

Below is your real Laravel controller example with both Query Builder and Raw SQL approaches.

### 11.1 Using Query Builder (Recommended)

```php
public function showUsers(){
    $users = DB::table('users')
        ->join('departments', 'users.department_id', '=', 'departments.id')
        ->select('users.*', 'departments.name as department_name')
        ->get();

    return view('test', ['data' => $users]);
}
```

### 11.2 Using Raw SQL

```php
public function showUsers(){
    $users = DB::select("SELECT users.*, departments.name AS department_name 
                         FROM users 
                         JOIN departments 
                         ON users.department_id = departments.id");

    return view('test', ['data' => $users]);
}
```

### Key Difference

| Feature     | Query Builder       | Raw SQL              |
| ----------- | ------------------- | -------------------- |
| Readability | High                | Medium               |
| Security    | Safe (auto binding) | Risky if not careful |
| Flexibility | Medium              | Very High            |

---

## 11.3 Insert Data Example

### Using Query Builder

```php
public function addUser(Request $req){

    $user = DB::table('users')->insert([
        'name'  => $req->name,
        'email' => $req->email,
        'phone' => $req->phone,
        'age'   => $req->age,
    ]);

    if($user){
        echo "<h1>Data saved</h1>";
    } else {
        echo "<h1>Data not saved</h1>";
    }
}
```

### Raw SQL Insert

```php
DB::insert("INSERT INTO users (name, email, phone, age) VALUES (?, ?, ?, ?)", [
    $req->name,
    $req->email,
    $req->phone,
    $req->age
]);
```

⚠️ Always use parameter binding (`?`) to prevent SQL Injection.

---

## 11.4 Pagination + Join Example (Controller)

```php
public function showUsers(){
    $users = DB::table('users')
        ->join('departments', 'users.department_id', '=', 'departments.id')
        ->select('users.*', 'departments.name as department_name')
        ->paginate(10);

    return view('test', ['data' => $users]);
}
```

### Blade File

```php
@foreach($data as $user)
    <p>{{ $user->name }} - {{ $user->department_name }}</p>
@endforeach

{{ $data->links() }}
```

---

## 11.5 Raw SQL with Conditions

```php
$users = DB::select("SELECT * FROM users WHERE age > ?", [18]);
```

---

## 11.6 Best Practices

* Prefer Query Builder for most cases
* Use Raw SQL only when needed (complex queries)
* Always use parameter binding in raw queries
* Avoid `select *` in production (select only needed columns)
* Combine joins + pagination carefully

---

## 12. Final Wrap

Now your complete Laravel topic includes:

* CSRF Security
* Pagination (paginate, simplePaginate, cursorPaginate)
* Joins (all types + pagination)
* Query Builder vs Raw SQL
* Real Controller Examples

---

✅ This is now interview-ready + practical implementation guide.

---

## 13. What is Laravel?

Laravel is a PHP web application framework that follows the MVC (Model-View-Controller) architecture. It is designed for clean code, scalability, and rapid development.

### Why Use Laravel?

* Clean and readable syntax
* Built-in authentication & security (CSRF, hashing)
* Powerful ORM (Eloquent)
* MVC architecture (separation of concerns)
* Routing system
* Blade templating engine
* Large ecosystem (queues, jobs, APIs, etc.)

---

## 14. Types of Laravel Usage

### 14.1 Traditional Laravel (Blade)

* Uses Blade templates
* Server-side rendering
* Example: Admin panels, simple apps

### 14.2 Laravel + API (Backend Only)

* Laravel used as REST API
* Frontend separate (React, Vue, Angular)

### 14.3 Laravel + SPA (Single Page App)

* Laravel backend + React/Vue frontend
* Communication via APIs

### 14.4 Laravel Full Stack (Livewire / Inertia)

* No full API needed
* Modern reactive UI without heavy JS frameworks

---

## 15. Laravel Folder Structure

```
app/
 ├── Http/
 │    ├── Controllers/
 │    ├── Middleware/
 │
 ├── Models/

bootstrap/

config/

database/
 ├── migrations/
 ├── seeders/

public/
 ├── index.php

resources/
 ├── views/
 │    ├── welcome.blade.php

routes/
 ├── web.php
 ├── api.php

storage/

tests/

vendor/
```

### Important Folders Explained

* **app/** → Core application logic (Models, Controllers)
* **routes/** → All routes (web & API)
* **resources/views/** → Blade UI files
* **database/** → Migrations & seed data
* **public/** → Entry point (index.php)
* **config/** → App configuration
* **vendor/** → Composer dependencies

---

## 16. MVC Architecture in Laravel

Laravel strictly follows MVC pattern.

### 16.1 Model (M)

* Handles database logic
* Example: User, Order

```php
class User extends Model {}
```

### 16.2 View (V)

* UI layer (Blade files)

```php
<h1>{{ $user->name }}</h1>
```

### 16.3 Controller (C)

* Handles request & response

```php
public function showUsers(){
    $users = User::all();
    return view('test', compact('users'));
}
```

---

## 17. MVC Flow (Request Lifecycle)

1. User sends request (URL)
2. Route handles request
3. Controller processes logic
4. Model interacts with database
5. Data returned to controller
6. Controller sends data to view
7. View renders response to user

---

## 18. Example Flow (Real)

### Route

```php
Route::get('/users', [TestController::class, 'showUsers']);
```

### Controller

```php
public function showUsers(){
    $users = DB::table('users')->get();
    return view('test', ['data' => $users]);
}
```

### View

```php
@foreach($data as $user)
    <p>{{ $user->name }}</p>
@endforeach
```

---

## 19. Final Complete Summary

Now your Laravel preparation includes:

* CSRF Protection
* Pagination (All types)
* Joins (Query Builder + Raw SQL)
* Controller Practical Examples
* Laravel Basics
* Folder Structure
* MVC Architecture & Flow

---

✅ You now have a full beginner-to-intermediate Laravel reference guide.



Laravel Eloquent ORM(Object-relation mapper) 
clear && Strong
easy syntax
complex Relatoinship between tables
  . one on one 
  . on to many
  . many to many    (complex query maybe )
  . observers and  scope 

supported database 
mysql
postgresql
sqlite 
    sql server


 step of working in the eloquent
 first step use model class to work eloquent  orm 


 method of 
 read -get()
 data of all -all()
 update -update()
 Delete -delete()


 example 
  model name  user::all()   

  select   name,city From users
  Users::select('name','city')->get()




  php artisan make:model User --controller --resource this is the cmd can u explain me and give me more cmd like that ok    


## Mass assignment 