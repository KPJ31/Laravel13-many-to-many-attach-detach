# Student and Course Many-to-Many

This Laravel project is a beginner example of a **many-to-many relationship**. A student can take several courses, and each course can have several students.

You can create, view, edit, and delete students and courses. Choose courses on the student create form. On the student edit form, checked courses stay selected and unchecked courses are removed when you save.

## What you will learn

- How Laravel uses a pivot table for a many-to-many relationship.
- How to define `belongsToMany()` in both models.
- How to save related records with `attach()`.
- How to remove relationships with `detach()`.
- How to validate checkbox values and show validation errors.
- How to write named routes by hand.
- How Laravel connects routes, controllers, models, migrations, and Blade views.

## Requirements

- PHP 8.3 or newer
- Composer
- MySQL, or another database supported by Laravel

## Setup and run

1. Install the PHP packages:

   ```bash
   composer install
   ```

2. Create `.env` if it does not exist. In macOS or Linux:

   ```bash
   cp .env.example .env
   ```

   In Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Configure the database values in `.env`. For MySQL, use your own database name, username, and password:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=m2mad
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Create the database named in `DB_DATABASE` in MySQL before running migrations.

4. Generate an application key and create the tables:

   ```bash
   php artisan key:generate
   php artisan migrate
   ```

5. Start Laravel's local server:

   ```bash
   php artisan serve
   ```

6. Open `http://127.0.0.1:8000`. Laravel redirects the home page to the student list.

## How the database is organized

### `students`

Stores a student's `id`, `name`, and unique `email`.

### `courses`

Stores a course's `id`, `name`, unique `code`, and optional `description`.

### `course_student`

This is the **pivot table**. A pivot table stores the IDs that connect two tables. Each row links one student to one course.

| student_id | course_id | Meaning |
| --- | --- | --- |
| 1 | 2 | Student 1 takes Course 2 |
| 1 | 3 | Student 1 also takes Course 3 |
| 2 | 2 | Student 2 also takes Course 2 |

`student_id` and `course_id` are foreign keys. The unique pair of those columns stops the same course from being linked to the same student more than once.

Laravel expects the pivot table name to combine the model names in alphabetical order: `Course` and `Student` become `course_student`. It also expects the foreign keys `course_id` and `student_id`.

## Model relationships

The `Student` model has a `courses()` relationship:

```php
public function courses(): BelongsToMany
{
    return $this->belongsToMany(Course::class);
}
```

The `Course` model has the opposite `students()` relationship:

```php
public function students(): BelongsToMany
{
    return $this->belongsToMany(Student::class);
}
```

`belongsToMany()` tells Eloquent to use the pivot table to find related records. Laravel can guess the table and foreign key names from the model names, so they do not need to be written as extra arguments here.

You can read the related records like this:

```php
$student->courses; // The courses for this student
$course->students; // The students in this course
```

## Student course workflow

1. Add courses from the **Courses** page.
2. Open the **Students** page and choose **Add student**.
3. Enter the student's name and email. Check any courses they will take.
4. Save the form. Laravel creates the student and attaches the checked courses.
5. Open the student and choose **Edit student and courses** to change their courses.
6. Check or uncheck courses, then save. Checked courses are attached; unchecked courses are detached.
7. Open a course to see its enrolled students.

The student details page displays the student's courses. Course selection and removal happen in the create and edit forms.

## How `attach()` and `detach()` work

Checkbox fields in the student forms use the name `course_ids[]`. The square brackets make the browser send the selected IDs as an array. For example, selecting courses 2 and 4 sends:

```php
['course_ids' => [2, 4]]
```

### Create a student and attach courses

`StudentController::store()` validates the form. `course_ids` is allowed to be empty, and each provided ID must exist in the `courses` table:

```php
'course_ids' => 'nullable|array',
'course_ids.*' => 'exists:courses,id',
```

The controller removes `course_ids` from the student fields, because that field belongs to the pivot table and is not a column in `students`:

```php
$courseIds = $validated['course_ids'] ?? [];
unset($validated['course_ids']);
```

It creates the student, then `attach()` writes the selected links into `course_student`:

```php
$student = Student::create($validated);
$student->courses()->attach($courseIds);
```

If no courses were checked, `$courseIds` is an empty array and the student is still created.

### Edit a student's courses

When the edit form is saved, the controller gets the checked course IDs and updates the student's details. It then uses these two calls:

```php
$student->courses()->detach();
$student->courses()->attach($courseIds);
```

`detach()` with no ID removes all of this student's current pivot links. `attach()` adds back the IDs checked in the form. The final links match the checkboxes. These calls do not delete the student or any course.

This is a simple learning approach. It clears and recreates the student's course links each time the edit form is saved.

## Routes

All routes are written individually in `routes/web.php`. They use named routes so links and forms can refer to a route by name instead of repeating a URL.

| Action | Student route name | Course route name |
| --- | --- | --- |
| List records | `students.index` | `courses.index` |
| Show create form | `students.create` | `courses.create` |
| Save new record | `students.store` | `courses.store` |
| Show one record | `students.show` | `courses.show` |
| Show edit form | `students.edit` | `courses.edit` |
| Save changes | `students.update` | `courses.update` |
| Delete record | `students.destroy` | `courses.destroy` |

For example, the student list route is:

```php
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
```

The route sends a `GET` request to `StudentController::index()`. Run this command to see every route:

```bash
php artisan route:list
```

## What happens when a form is submitted

Adding a student follows this path:

1. `resources/views/students/create.blade.php` displays the form.
2. The form sends a `POST` request to the `students.store` route.
3. `@csrf` adds Laravel's security token to the form.
4. `StudentController::store()` validates the submitted values.
5. `Student::create()` saves the student fields.
6. `attach()` saves the selected course links in `course_student`.
7. Laravel redirects to the new student's page with a success message.

HTML forms only support `GET` and `POST`. The edit and delete forms use Blade's `@method('PUT')` and `@method('DELETE')` to tell Laravel which action they should perform.

## Controller actions

Both controllers use the same CRUD pattern. CRUD means **Create, Read, Update, and Delete**.

| Action | What it does |
| --- | --- |
| `index` | Gets records and displays the list page |
| `create` | Displays a blank create form |
| `store` | Validates and saves a new record |
| `show` | Displays one record |
| `edit` | Displays a form with the saved values |
| `update` | Validates and saves changes |
| `destroy` | Deletes a record |

Student create and update also save course relationships. Course pages show how many students are enrolled and list the students for a course.

The controller parameters `Student $student` and `Course $course` use **route model binding**. For `/students/4`, Laravel finds student 4 and passes the model to the controller. If that student does not exist, Laravel returns a not-found response.

## Validation

| Field | Rule | Meaning |
| --- | --- | --- |
| Student name | `required|string|max:255` | A name must be entered and can be up to 255 characters |
| Student email | `required|email|unique:students,email` | A valid email must be entered and must be unique |
| Course name | `required|string|max:255` | A course name must be entered |
| Course code | `required|string|max:30|unique:courses,code` | A unique course code of up to 30 characters is required |
| Course description | `nullable|string|max:2000` | A description is optional |
| `course_ids` | `nullable|array` | Course selection is optional and is sent as an array |
| Each `course_ids` value | `exists:courses,id` | The selected course must exist |

Update rules allow a student to keep their current email or a course to keep its current code. If validation fails, Laravel returns to the form. Blade's `@error` blocks display the matching message.

## Main project files

| File or folder | Purpose |
| --- | --- |
| `app/Models/Student.php` | Student fields and the `courses()` relationship |
| `app/Models/Course.php` | Course fields and the `students()` relationship |
| `app/Http/Controllers/StudentController.php` | Student CRUD and course selection logic |
| `app/Http/Controllers/CourseController.php` | Course CRUD logic |
| `routes/web.php` | Manual named routes |
| `database/migrations/` | Creates the student, course, and pivot tables |
| `resources/views/students/` | Student list, create, edit, and show pages |
| `resources/views/courses/` | Course list, create, edit, and show pages |
| `resources/views/layouts/app.blade.php` | Shared layout and styling |

The `$fillable` property in each model lists which fields can be saved through `create()` or `update()`. For example, a student's `name` and `email` are fillable; `course_ids` is not a student table field, so the controller handles it separately.

## Useful commands

```bash
php artisan migrate         # Create tables for migrations that have not run
php artisan migrate:status  # Show migration status
php artisan route:list      # Show all routes
php artisan view:clear      # Clear compiled Blade views
php artisan serve           # Start the local development server
```

## Common problems

- **Database connection error:** Check that MySQL is running and that the `.env` database values are correct.
- **Unknown database:** Create the database named by `DB_DATABASE` before running migrations.
- **Application key missing:** Run `php artisan key:generate`.
- **Duplicate email or course code:** Each student email and course code must be unique.
- **No courses in the student form:** Add courses from the **Courses** page first.
- **Course selection disappears after validation:** Check the validation message and select the courses again if needed.
