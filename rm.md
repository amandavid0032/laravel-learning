# Laravel CSRF & Pagination Guide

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
