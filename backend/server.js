// backend/js/server.js
const http = require("http");
const mysql = require("mysql");

// Conexión a MySQL
const db = mysql.createConnection({
  host: "localhost",
  user: "root",       // cambia según tu usuario
  password: "",       // pon tu contraseña de MySQL
  database: "crud_db" // asegúrate de crear esta BD antes
});

db.connect(err => {
  if (err) throw err;
  console.log("✅ Conectado a la base de datos MySQL");
});

// Servidor HTTP nativo
const server = http.createServer((req, res) => {
  res.setHeader("Access-Control-Allow-Origin", "*");
  res.setHeader("Content-Type", "application/json");

  if (req.url === "/users" && req.method === "GET") {
    db.query("SELECT * FROM users", (err, result) => {
      if (err) {
        res.statusCode = 500;
        res.end(JSON.stringify({ error: "Error en la consulta" }));
      } else {
        res.end(JSON.stringify(result));
      }
    });
  }
});

server.listen(3000, () => {
  console.log("🚀 Servidor corriendo en http://localhost:3000");
});
