# Student and Course Many-to-Many Project

A small Laravel project for learning how students and courses can have a many-to-many relationship.

- A student can take many courses.
- A course can have many students.
- The `course_student` table connects students and courses.
- Select courses while creating or editing a student. Unchecking a course while editing detaches it when you save.

## Requirements

- PHP 8.3 or newer
- Composer
- MySQL, or another database supported by Laravel

## Run the project

1. Install PHP packages:

   ```bash
   composer install
   ```

2. Create your environment file if you do not have one yet:

   ```bash
   cp .env.example .env
   ```

   In Windows PowerShell, use `Copy-Item .env.example .env`.

3. Set your database connection in `.env`. For MySQL, update these values to match your local database:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=m2mad
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create the `m2mad` database in MySQL first, or use the name of a database you already have.

4. Create the Laravel application key and database tables:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. Start the local server:

   ```bash
   php artisan serve
   ```

6. Open `http://127.0.0.1:8000`. The home page redirects to the students page.

## Database design

### `students`

Stores each student's `id`, `name`, and unique `email`.

### `courses`

Stores each course's `id`, `name`, unique `code`, and optional `description`.

### `course_student`

This is the pivot table. A pivot table stores the IDs that connect two tables. Each row connects one student to one course:

| student_id | course_id | Meaning |
| --- | --- | --- |
| 1 | 2 | Student 1 is enrolled in Course 2 |
| 1 | 3 | Student 1 is also enrolled in Course 3 |
| 2 | 2 | Student 2 is also enrolled in Course 2 |

The `course_id` and `student_id` columns are foreign keys. The unique pair prevents the same course from being attached to the same student twice.

The table names use Laravel's convention: the two model names in alphabetical order, singular, separated by an underscore: `course_student`.

## How the relationship works

The `courses()` method in `Student` tells Laravel to find a student's courses through `course_student`:

```php
public function courses(): BelongsToMany
{
    return $this->belongsToMany(Course::class);
}
```

The `students()` method in `Course` defines the relationship in the other direction:

```php
public function students(): BelongsToMany
{
    return $this->belongsToMany(Student::class);
}
```

Because the table and foreign key names follow Laravel's conventions, `belongsToMany()` can find the pivot table automatically.

Examples:

```php
$student->courses; // Get this student's courses
$course->students; // Get the students taking this course
```

## Attach and detach courses

The student page shows courses that are not attached to that student. The checkbox form sends the selected course IDs as an array called `course_ids`.

In `StudentController`, Laravel checks that at least one course was selected and that every selected course exists:

```php
$validated = $request->validate([
    'course_ids' => 'required|array|min:1',
    'course_ids.*' => 'required|exists:courses,id',
]);
```

When creating a student, `attach()` adds the selected course IDs to the pivot table:

```php
$student->courses()->attach($validated['course_ids']);
```

When editing a student, the controller first detaches all current course links, then attaches the checked course IDs:

```php
$student->courses()->detach();
$student->courses()->attach($courseIds);
```

This leaves the pivot table with exactly the courses that are checked in the edit form. `detach()` and `attach()` only change pivot rows; they do not delete the student or courses.

## Page flow

1. Open **Courses** and add one or more courses.
2. Open **Students** and select **Add student**.
3. Enter the student's details and check any courses they will take.
4. Save the student. Their details and course enrollments are saved together.
5. To change enrollments, open the student and select **Edit student and courses**.
6. Check a course to attach it, or uncheck a course to detach it, then save changes.
7. Open a course to see its enrolled students.

## Main files

| File | What it does |
| --- | --- |
| `app/Models/Student.php` | Student fields and the `courses()` relationship |
| `app/Models/Course.php` | Course fields and the `students()` relationship |
| `app/Http/Controllers/StudentController.php` | Student pages and course enrollment updates |
| `app/Http/Controllers/CourseController.php` | Course pages and CRUD actions |
| `routes/web.php` | Named routes for each page and action |
| `database/migrations/` | Creates students, courses, and the pivot table |
| `resources/views/students/` | Student list, forms, and enrollment page |
| `resources/views/courses/` | Course list, forms, and enrolled students page |
| `resources/views/layouts/app.blade.php` | Shared page layout and simple styling |

## Routes

Routes are written one by one in `routes/web.php`, so each URL and controller action is easy to see. For example:

```php
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::post('/students', [StudentController::class, 'store'])->name('students.store');
```

Blade pages use the route names to create links and forms, such as `route('students.index')`. View the full route list with:

```bash
php artisan route:list
```

The main route names are:

| Action | Student route | Course route |
| --- | --- | --- |
| List | `students.index` | `courses.index` |
| Show add form | `students.create` | `courses.create` |
| Save new record | `students.store` | `courses.store` |
| Show one record | `students.show` | `courses.show` |
| Show edit form | `students.edit` | `courses.edit` |
| Save changes | `students.update` | `courses.update` |
| Delete | `students.destroy` | `courses.destroy` |

Student course selections are submitted through the student create and update routes.

## What happens when you submit a form

For example, adding a student follows this path:

1. `resources/views/students/create.blade.php` displays the form.
2. The form sends a `POST` request to the `students.store` route. `@csrf` adds Laravel's form security token.
3. `StudentController::store()` validates the name and email.
4. `Student::create($validated)` saves the student's details to `students`.
5. `attach()` saves selected course links in `course_student`.
6. Laravel redirects to the new student's page and displays a success message.

Editing uses a `PUT` request. HTML forms do not support `PUT` directly, so Blade's `@method('PUT')` tells Laravel which request method to use. Deleting works the same way with `@method('DELETE')`.

## What each controller action does

The student and course controllers use the same simple CRUD pattern:

| Method | Purpose |
| --- | --- |
| `index` | Gets records and displays the list page |
| `create` | Displays an empty form |
| `store` | Validates and saves a new record; for students, attaches selected courses |
| `show` | Displays one record |
| `edit` | Displays a form filled with the saved values |
| `update` | Validates and saves edits; for students, attaches and detaches selected courses |
| `destroy` | Deletes a record |

The `Student $student` and `Course $course` parameters use route model binding. For a URL such as `/students/4`, Laravel finds student 4 and passes the model into the controller. If there is no matching record, Laravel returns a not-found response.

## Validation rules in this project

| Field | Rule | Meaning |
| --- | --- | --- |
| Student name | `required|string|max:255` | A name must be provided and can be up to 255 characters |
| Student email | `required|email|unique:students,email` | A valid email is required and must not already be used |
| Course name | `required|string|max:255` | A course name must be provided |
| Course code | `required|string|max:30|unique:courses,code` | A short, unique course code is required |
| Course description | `nullable|string|max:2000` | A description is optional |
| Selected course IDs | `sometimes|array` | Course selection is optional |
| Each selected course | `exists:courses,id` | Every submitted ID must belong to an existing course |

If validation fails, Laravel returns to the form and makes the error messages available to the Blade `@error` blocks beside each field.

## CRUD and validation

CRUD means **Create, Read, Update, and Delete**. Both students and courses have list, add, view, edit, and delete pages. Controllers validate form data before saving it. The models' `$fillable` lists allow only the fields used by these forms to be saved through `create()` and `update()`.

Email addresses and course codes must be unique. When editing, the validation rule allows the record to keep its own existing email or code.

## Useful Laravel commands

```bash
php artisan migrate         # Create tables that have not been migrated
php artisan migrate:status  # See which migrations have run
php artisan route:list      # See the application's routes
php artisan view:clear      # Clear compiled Blade views
```

## Common issues

- **Database connection error:** Check that MySQL is running and that the `.env` database values are correct.
- **Unknown database:** Create the database named in `DB_DATABASE` before running migrations.
- **App key missing:** Run `php artisan key:generate`.
- **Duplicate email or course code:** Each email and course code must be unique.
- **No courses to select:** Add courses first, then open a student page.
