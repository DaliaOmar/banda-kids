const fs = require('fs');
const { execSync } = require('child_process');

function createFile(path, content) {
  fs.mkdirSync(path.split('/').slice(0, -1).join('/'), { recursive: true });
  fs.writeFileSync(path, content);
}

// === Backend Setup ===
console.log("🚀 إنشاء Backend...");
fs.mkdirSync('backend', { recursive: true });

// package.json
createFile('backend/package.json', `{
  "name": "banda-backend",
  "version": "1.0.0",
  "main": "server.js",
  "scripts": {
    "start": "node server.js",
    "dev": "nodemon server.js"
  },
  "dependencies": {
    "express": "^4.18.2",
    "mongoose": "^7.2.2",
    "dotenv": "^16.3.1",
    "cors": "^2.8.5",
    "jsonwebtoken": "^9.0.1",
    "bcryptjs": "^2.4.3",
    "multer": "^1.4.5-lts.1"
  },
  "devDependencies": {
    "nodemon": "^2.0.22"
  }
}`);

// server.js
createFile('backend/server.js', `
const express = require('express');
const mongoose = require('mongoose');
const cors = require('cors');
require('dotenv').config();
const app = express();
app.use(cors());
app.use(express.json());

// Test route
app.get('/', (req, res) => res.send('Banda Kids Backend is running!'));

// Connect DB
mongoose.connect(process.env.MONGO_URI || 'mongodb://127.0.0.1:27017/banda_kids')
.then(() => console.log('MongoDB connected'))
.catch(err => console.error(err));

const PORT = process.env.PORT || 5000;
app.listen(PORT, () => console.log(\`Backend running on port \${PORT}\`));
`);

// .env.example
createFile('backend/.env.example', `PORT=5000
MONGO_URI=mongodb://127.0.0.1:27017/banda_kids
JWT_SECRET=YourJWTSecretKey`);

// === Frontend Setup ===
console.log("🚀 إنشاء Frontend...");
execSync('npm create vite@latest frontend -- --template react', { stdio: 'inherit' });
console.log("📦 تثبيت dependencies frontend...");
execSync('cd frontend && npm install && npm install axios react-router-dom zustand tailwindcss postcss autoprefixer && npx tailwindcss init -p', { stdio: 'inherit' });

// === Admin Panel Setup ===
console.log("🚀 إنشاء Admin Panel...");
execSync('npm create vite@latest admin-panel -- --template react', { stdio: 'inherit' });
console.log("📦 تثبيت dependencies admin...");
execSync('cd admin-panel && npm install && npm install axios react-router-dom zustand tailwindcss postcss autoprefixer && npx tailwindcss init -p', { stdio: 'inherit' });

console.log("✅ كل المشاريع تم إنشاؤها بنجاح!");
console.log("📂 مجلدات: backend / frontend / admin-panel");
console.log("💡 الآن يمكنك فتح كل مشروع وتبدأ التطوير.");
