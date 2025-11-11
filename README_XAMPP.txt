README - Todo App (PHP + MySQL)

1) Copia la carpeta 'todo-app' en: C:\xampp\htdocs\
   Quedará como: C:\xampp\htdocs\todo-app\

2) Arranca Apache y MySQL en XAMPP Control Panel.

3) Crea la BD en phpMyAdmin:
   - Abre http://localhost/phpmyadmin
   - Crea base llamada: todo_app
   - Importa el archivo: schema.sql

4) Edita credenciales si hace falta:
   - En XAMPP normalmente: usuario 'root' y contraseña vacía
   - Si cambiaste algo: abre config.php y ajusta $DB_USER y $DB_PASS

5) Abre la app:
   - http://localhost/todo-app/
   - Regístrate (el 1er usuario será 'admin').
   - Crea otro usuario para probar el rol 'user'.

6) Notas:
   - Admin ve y gestiona todas las tareas y puede asignarlas a otros.
   - User solo ve/gestiona sus tareas.
   - CSRF y sesiones activas para seguridad básica.
