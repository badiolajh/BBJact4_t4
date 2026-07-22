## Explicacion de mi API
Mi api es sobre estudaintes, los campos que tienen son: 
+------------+---------------------+------+-----+---------+----------------+
| id         | bigint(20) unsigned | NO   | PRI | NULL    | auto_increment |
| name       | varchar(255)        | NO   |     | NULL    |                |
| email      | varchar(255)        | NO   |     | NULL    |                |
| password   | varchar(255)        | NO   |     | NULL    |                |
| phone      | varchar(255)        | NO   |     | NULL    |                |
| language   | varchar(255)        | NO   |     | NULL    |                |
| created_at | timestamp           | YES  |     | NULL    |                |
| updated_at | timestamp           | YES  |     | NULL    |                |
+------------+---------------------+------+-----+---------+----------------+

Para poder usarla es necesario contar con un token
que se puede poner en la pestaña de Auth

## Endpoints de la API

* **Registro:**

Para poder registrarse es necesario rellenar los campos anteriores, al registrar generara un token
nos servira para realizar las demas peticiones.

Al realizar correctamente la peticion nos mandara un mensaje de "Registro exitoso".


  ![Registro](public/images/Post_Registro.png)

* **Login:**

  Aqui uicamente se pedira en email y un password, si la peticion es exito nos dira un mensaje de "Login exitoso".

  ![Login](public/images/Post_Login.png)

* **Obtener todos los students (GET):**

  Aqui podremos solicitar todos los estudiantes en la BD, para poderla realizar es necesaria el token, puede ser cualquiera generado.
  
  ![Obtener students](public/images/GET_obtener_estudents.png)

* **Obtener student por ID (GET):**

  Es lo mismo que el anterios, con la diferencia de que aqui tendremos que poner el id del usaurio que querramos ver, esto va la parte de la url.
  
  ![Obtener student por ID](public/images/GET_obtener_estudents_by_id.png)

* **Crear nuevo student (POST):**

  Para crear un nuevo studiante se solicita rellenar todos los datos y aqui si es necesario contar con un token.
  
  ![Nuevo student](public/images/Post_nuevo_student.png)

* **Actualizar student completo (PUT):**

  Aqui podemos actualizar cualquier estudiante de la BD, para indicar cual queremos actualizar es necesatio poner el id en la url
  Es necesario llenar todos los datos y contar con cualquier token.
  
  ![Actualización PUT](public/images/PUT_actualizacion_de_students.png)

* **Actualización parcial (PATCH):**

  Aqui podemos actualizar cualquier estudiante de la BD, para indicar cual queremos actualizar es necesatio poner el id en la url
  No es necesario llenar todos los datos pero si contar con cualquier token.
  
  ![Actualización PATCH](public/images/PATCH_Actualizacion_no_obligatoria.png)

* **Borrar student (DELETE):**

  Para borrar un estudiante de la BD, debemos indicar obligariamente en la parte de la url el id del estudiante a eliminar
  Necesitamos contar con un token.
  
  ![Borrar student](public/images/DEL_borrar_student.png)
