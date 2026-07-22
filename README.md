## Explicacion de mi API
Mi api es sobre estudaintes, los campos que tienen son: 

id   - este es autoincrementable, no es necesario ponerlo en las peticiones <br>
name  - admite hasta 255 caracteres <br>
email - el emai debe ser unico por usuario es decir no se debe repetir y debe contener el formato del email <br>
password - puedes poner cualquier caracter pero con la condicion de que deben ser minimo 8 caracteres <br>
phone  - aqui si o si deben ser exactamente 10 digitos <br>
language - puedes elegir entre: English,Spanish,French. <br>

Para poder usarla es necesario contar con un token
que se puede poner en la pestaña de Auth

## Endpoints de la API

* **Registro:**

http://2.24.77.138:8081/api/register <br>

Para poder registrarse es necesario rellenar los campos anteriores, al registrar generara un token <br>
nos servira para realizar las demas peticiones. <br>
 
Al realizar correctamente la peticion nos mandara un mensaje de "Registro exitoso". <br>
Nos mostrara un formato json con todos los datos del estudainte y nos mandara un codigo 201 <br>


  ![Registro](public/images/Post_Registro.png)

* **Login:**

http://2.24.77.138:8081/api/login <br>

  Aqui uicamente se pedira en email y un password, si la peticion es exito nos dira un mensaje de "Login exitoso". <br>
  caso contrario si ponemos incorrectamen el email o la contrase;a (Al menos uno mal) nos dira "Credenciales incorrectas" <br>
  Una vez validado todo nos mos mostrara aparte del mensaje de login exitoso, tambien un json con todos los datos, un token generado para este usuario y el codigo 200 <br>

  ![Login](public/images/Post_Login.png)

* **Obtener todos los students (GET):**

http://2.24.77.138:8081/api/students <br>

Accept application/json <br>
Auth: 1|HpYAa9Xq6oKlyPXrlMFs99QjBDMyuDR2hnZkyU7D31d7e194 <br>

  Aqui podremos solicitar todos los estudiantes en la BD, para poderla realizar es necesaria el token, puede ser cualquiera generado. <br>
  Una vez validado el token nos mostrara 10 usaurios por pagina en formato json.<br>
  
  
  ![Obtener students](public/images/GET_obtener_estudents.png)

* **Obtener student por ID (GET):**

http://2.24.77.138:8081/api/students/2 <br>

Accept application/json <br>
Auth: 1|HpYAa9Xq6oKlyPXrlMFs99QjBDMyuDR2hnZkyU7D31d7e194 <br>

  Es lo mismo que el anterios, con la diferencia de que aqui tendremos que poner el id del usaurio que querramos ver, esto va la parte de la url. <br>
  Solo nos mostrara en formato json el usuario solicitado. <br>
  
  ![Obtener student por ID](public/images/GET_obtener_estudents_by_id.png)

* **Crear nuevo student (POST):**

http://2.24.77.138:8081/api/students <br>

Accept application/json <br>
Content-Type application/json <br>
Auth: 1|HpYAa9Xq6oKlyPXrlMFs99QjBDMyuDR2hnZkyU7D31d7e194 <br>

  Para crear un nuevo studiante se solicita rellenar todos los datos y aqui si es necesario contar con un token.
  
  ![Nuevo student](public/images/Post_nuevo_student.png)

* **Actualizar student completo (PUT):**

http://2.24.77.138:8081/api/students/2 <br>

Accept application/json <br>
Content-Type application/json <br>
Auth: 2|hAUGAdudXfgIwJDCi8N47bztE7x993o3xslJ1blc42bcd0e5 <br>

  Aqui podemos actualizar cualquier estudiante de la BD, para indicar cual queremos actualizar es necesatio poner el id en la url <br>
  Es necesario llenar todos los datos y contar con cualquier token. <br>
  
  ![Actualización PUT](public/images/PUT_actualizacion_de_students.png)

* **Actualización parcial (PATCH):**

http://2.24.77.138:8081/api/students/2 <br>

Accept application/json <br>
Content-Type application/json <br>
Auth: 2|hAUGAdudXfgIwJDCi8N47bztE7x993o3xslJ1blc42bcd0e5 <br>

  Aqui podemos actualizar cualquier estudiante de la BD, para indicar cual queremos actualizar es necesatio poner el id en la url
  No es necesario llenar todos los datos pero si contar con cualquier token.
  
  ![Actualización PATCH](public/images/PATCH_Actualizacion_no_obligatoria.png)

* **Borrar student (DELETE):**

http://2.24.77.138:8081/api/students/4 <br>

Auth: 4|1AbZHYgeaxBiwlKxsJ89MNkLCd5zqMjmh06wrVkp254ab87e <br>

  Para borrar un estudiante de la BD, debemos indicar obligariamente en la parte de la url el id del estudiante a eliminar
  Necesitamos contar con un token.
  
  ![Borrar student](public/images/DEL_borrar_student.png)
