# PLUS PC DOCUMENTACION
***
### 1. [Base de datos](#id1)
### 2. [Segundo apartado](#id2)
***
# Base de datos <a name="id1"> </a>
***
# Diseño de las Tablas de la Base de Datos de PlusPc

## 1. Tabla `users` (viene con Laravel Breeze)

| Campo                | Tipo / Restricciones                | Explicación y funcionamiento                                      |
|----------------------|-------------------------------------|-------------------------------------------------------------------|
| id                   | bigint unsigned, PK, auto_increment | Identificador único del usuario.                                  |
| name                 | string                              | Nombre completo del cliente (perfil, emails, facturas).           |
| email                | string, unique                      | Email único para login y comunicaciones.                          |
| email_verified_at    | timestamp, nullable                 | Fecha de verificación del email.                                  |
| password             | string                              | Contraseña hasheada.                                              |
| remember_token       | string, nullable                    | Token para "recordarme" en login.                                 |
| created_at           | timestamp                           | Fecha de registro.                                                |
| updated_at           | timestamp                           | Fecha de última modificación.                                     |

**Rol en la app**: Usuarios normales compran. Admin gestiona todo.

## 2. Tabla `categories`

| Campo                | Tipo / Restricciones                | Explicación y funcionamiento                                      |
|----------------------|-------------------------------------|-------------------------------------------------------------------|
| id                   | bigint unsigned, PK, auto_increment | Identificador único de la categoría.                              |
| name                 | string                              | Nombre visible (ej. "Tarjetas Gráficas").                          |
| slug                 | string, unique                      | URL-friendly (ej. "tarjetas-graficas") para rutas SEO.            |
| description          | text, nullable                      | Descripción larga (página de categoría).                          |
| image                | string, nullable                    | Imagen/banner de la categoría.                                    |
| created_at           | timestamp                           | Fecha de creación.                                                |
| updated_at           | timestamp                           | Fecha de modificación.                                            |

**Rol en la app**: Organiza productos (relación 1:n).

## 3. Tabla `products`

| Campo                | Tipo / Restricciones                | Explicación y funcionamiento                                      |
|----------------------|-------------------------------------|-------------------------------------------------------------------|
| id                   | bigint unsigned, PK, auto_increment | Identificador único del producto.                                 |
| name                 | string                              | Nombre completo (ej. "AMD Ryzen 7 7800X3D").                       |
| slug                 | string, unique                      | URL-friendly (ej. "amd-ryzen-7-7800x3d") para rutas SEO.           |
| description          | text                                | Descripción detallada (WYSIWYG).                                  |
| price                | decimal(8,2)                        | Precio actual (ej. 499.99).                                       |
| stock                | integer, default 0                  | Cantidad disponible ("Agotado" si 0).                             |
| image                | string, nullable                    | Imagen principal.                                                 |
| featured             | boolean, default false              | Destacado en home/sliders.                                        |
| category_id          | foreignId → categories.id, cascade  | Relación con categoría.                                           |
| deleted_at           | timestamp, nullable                 | Soft deletes (historial pedidos).                                 |
| created_at           | timestamp                           | Fecha de creación.                                                |
| updated_at           | timestamp                           | Fecha de modificación.                                            |

**Rol en la app**: Catálogo principal.

## 4. Tabla `orders`

| Campo                | Tipo / Restricciones                | Explicación y funcionamiento                                      |
|----------------------|-------------------------------------|-------------------------------------------------------------------|
| id                   | bigint unsigned, PK, auto_increment | Identificador único del pedido.                                   |
| user_id              | foreignId → users.id, cascade       | Usuario propietario.                                              |
| order_number         | string, unique                      | Código legible (ej. "PLUS-20260001").                              |
| total                | decimal(10,2)                       | Precio final calculado.                                           |
| status               | string, default 'pending'           | pending, paid, shipped, cancelled, refunded.                      |
| payment_id           | string, nullable                    | ID de PayPal.                                                     |
| created_at           | timestamp                           | Fecha del pedido.                                                 |
| updated_at           | timestamp                           | Último cambio de estado.                                          |

**Rol en la app**: Registro de compras (protegido por policy).

## 5. Tabla `order_items` (pivote con extras)

| Campo                | Tipo / Restricciones                | Explicación y funcionamiento                                      |
|----------------------|-------------------------------------|-------------------------------------------------------------------|
| id                   | bigint unsigned, PK, auto_increment | Identificador (opcional).                                         |
| order_id             | foreignId → orders.id, cascade      | Pedido asociado.                                                  |
| product_id           | foreignId → products.id, cascade    | Producto asociado.                                                |
| quantity             | integer                             | Cantidad comprada.                                                |
| unit_price           | decimal(8,2)                        | Precio histórico en momento de compra.                            |
| subtotal             | decimal(10,2)                       | quantity × unit_price.                                            |
| created_at           | timestamp                           | Fecha creación.                                                   |
| updated_at           | timestamp                           | Fecha modificación.                                               |

**Rol en la app**: Relación n:n con columnas extras.

## Modelos y relaciones Eloquent

Una vez que la base de datos estaba migrada y las tablas creadas correctamente, el siguiente paso natural fue definir las relaciones en los modelos con Eloquent. Esto era clave porque sin ellas la BD es solo un conjunto de tablas aisladas, pero con las relaciones todo empieza a "hablar" entre sí y podemos consultar datos de forma cómoda y eficiente.

Este apartado cumple directamente uno de los requisitos mínimos del proyecto:
- Relación **1:n** entre Category y Products (una categoría tiene muchos productos).
- Relación **n:n** entre Order y Product, usando la tabla `order_items` con columnas extras (`quantity`, `unit_price` y `subtotal`), tal como pedía el enunciado.

## Recursos:
1. (Tipos de columnas)https://laravel.com/docs/12.x/migrations#available-column-types
2. (Migraciones)https://aprendible.com/lecciones/que-son-y-como-funcionan-las-migraciones-en-laravel-11
3. (Relaciones)https://www.youtube.com/watch?v=xIfd6GjT0YA , https://laravel.com/docs/11.x/eloquent-relationships
4. 4(Scopes)https://www.youtube.com/watch?v=XCC6oayl7tA
# Segundo apartado<a name="id2"></a>
Texto del segundo apartado
