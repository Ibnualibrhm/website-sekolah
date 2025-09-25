
# Copilot Instructions for web-sekolah (Laravel)

## Project Overview
This is a Laravel-based school management app. It uses standard Laravel MVC structure with custom conventions for student/teacher/admin data, authentication, and dashboard flows.

## Architecture & Data Flow
- Main entities: Student, Teacher, Admin, Photo (see `app/Models/`)
- Data flows: CRUD via controllers (e.g. `StudentController`, `ManageStudentController`), Blade views in `resources/views/`, and routes in `routes/web.php`.
- Student photos are managed via a `photos` relation and uploaded to `storage/app/public/uploads/photos`.
- Auth uses Laravel guards for `student` and `teacher` roles.

## Developer Workflows
- Install: `composer install`, copy `.env.example` to `.env`, set DB, then `php artisan migrate --seed`.
- Run: `php artisan serve` (dev server at http://localhost:8000)
- Clear cache: `php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear`
- Main dashboard: `/app` (DashboardController)
- Student profile: `/student-profile` (StudentController)
- Edit student: POST `/student/edit` or `/manage-student/edit`

## Project-Specific Patterns
- Field names in DB, model, and Blade must match exactly (e.g. `phone_number`, `gender`, `NIS`, `NISN`).
- If a field is missing in migration or `$fillable`, it will not be available in the view.
- Use `$fillable` in models to control mass assignment (see `app/Models/Student.php`).
- Example Blade form for editing student:
```php
<form method="POST" action="{{ route('student.edit') }}">
    @csrf
    <input type="hidden" name="id" value="{{ $student->id }}">
    <input type="text" name="name" value="{{ $student->name }}">
    <input type="email" name="email" value="{{ $student->email }}">
    <input type="text" name="phone_number" value="{{ $student->phone_number }}">
    <select name="gender">
        <option value="Laki-laki" {{ $student->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
        <option value="Perempuan" {{ $student->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
    </select>
    <button type="submit">Simpan</button>
</form>
```

## Integration Points
- Auth: Laravel guards for `student` and `teacher` (see `config/auth.php`)
- File uploads: Student photos via `StudentController@uploadFoto`, stored in `storage/app/public/uploads/photos` and referenced in `Photo` model.
- Route structure: see `routes/web.php` for all endpoints and middleware usage.

## Troubleshooting
- If a field does not appear in the view:
  - Check migration and DB table for the field
  - Ensure it is in the model's `$fillable` array
  - Controller must pass the field to the view
  - Blade must reference the correct field name
- For 500 errors, check `storage/logs/laravel.log` for details

If you find unclear or undocumented patterns, ask the user for clarification or real workflow examples.
