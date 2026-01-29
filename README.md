# 📚 Books API - Laravel 12 + Docker 🐳

¡Bienvenido a la **Books API**! Una solución robusta y moderna para gestionar autores y libros, construida con los estándares más altos de seguridad y rendimiento.

---

## 🚀 Inicio Rápido (Instalación en 1 minuto)

Sigue estos pasos para tener la API funcionando de inmediato:

1. **Clonar el repositorio** 📥

    ```bash
    git clone <url-del-repo>
    cd books-api
    ```

2. **Preparar el entorno** 📄

    ```bash
    cp .env.docker .env
    ```

3. **Levantar con Docker** 🐳

    ```bash
    docker-compose up -d --build
    ```

¡Y listo! La API estará disponible en: **`http://localhost:8888`** 🚀

---

## 🛠️ ¿Qué incluye este proyecto?

- **Autenticación Blindada** 🔐: JWT usando algoritmo **RS256** (Llaves asimétricas RSA de 4096 bits).
- **Infraestructura de Microservicios** 🏗️:
  - **PostgreSQL 16**: Base de datos relacional robusta.
  - **Redis**: Gestión de colas (Jobs) ultra rápida.
  - **Nginx**: Servidor web optimizado.
- **Automatización Total** 🤖:
  - **Auto-Certs**: Las llaves JWT se generan solas al iniciar.
  - **Auto-Migrate**: Tablas creadas automáticamente.
  - **Auto-Seed**: Base de datos poblada con **5 autores y 15 libros** en el primer inicio.
- **Documentación Interactiva** 📖: Swagger UI disponible en la raíz `/`.
- **Calidad Garantizada** ✅: +50 tests automatizados con Pest.

---

## 📝 Primeros Pasos (Acceso)

Por seguridad, la API no incluye usuarios pre-registrados. Sigue este flujo para empezar:

1. **Registro** 👤: Envía un `POST` a `/api/register` con tus datos.
2. **Login** 🔑: Haz login en `/api/login` para obtener tu token de acceso.
3. **Autorización** 🛡️: En Swagger, usa el botón **"Authorize"** y pega tu token.

---

## 📖 Documentación de la API

Accede a la documentación interactiva y prueba los endpoints directamente desde tu navegador:
👉 **[http://localhost:8888](http://localhost:8080)**

---

## 🧪 Testing

Para ejecutar la suite de pruebas dentro de Docker, asegúrate de que los contenedores estén corriendo y usa el siguiente comando:

```bash
# Ejecutar todos los tests
docker-compose exec app php artisan test
```

También puedes ejecutar un archivo de test específico:

```bash
# Ejecutar un test específico
docker-compose exec app php artisan test tests/Feature/AuthorTest.php
```

---

## 📦 Comandos Útiles

- **Ver Logs** 📜: `docker-compose logs -f`
- **Detener servicios** 🛑: `docker-compose down`
- **Entrar al contenedor** 💻: `docker-compose exec app bash`

---

Hecho con ❤️ para una gestión de libros eficiente.
