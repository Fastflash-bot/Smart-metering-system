const mysql = require('mysql2');
const db = mysql.createConnection({
  host: 'localhost',
  user: 'root',          // Replace with your MySQL username
  password: "",          // Replace with your MySQL password (leave blank if none)
  database: 'project_db'
});

db.connect(err => {
  if (err) {
    console.error('❌ Database connection failed: ' + err.stack);
    return;
  }
  console.log('✅ Connected to MySQL as ID ' + db.threadId);

  db.query('SELECT * FROM users', (err, results) => {
    if (err) throw err;
    console.log('👥 Users:', results);
    db.end(); // close the connection after query
  });
});
