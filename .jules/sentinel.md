## 2025-05-14 - [Mass Assignment Risk in User Role and IDs]
**Vulnerability:** The `User` model included `role` in its `$fillable` array, and the `Product` model included `id`.
**Learning:** This allowed for potential privilege escalation (users setting their own role to 'admin') and primary key manipulation during mass assignment operations (like `create` or `update` using request data).
**Prevention:** Always exclude sensitive administrative fields and primary keys from `$fillable`. Use `forceCreate()` in trusted contexts like seeders to set these fields.
