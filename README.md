# 🎓 Student Assistant — PHP & MySQL Website

A web application that helps students browse and register for courses. Students can sign up, log in, view available courses and see course details, all backed by a MySQL database.

🔗 **Live preview (front end):** [rimasadev.github.io/simple-website](https://rimasadev.github.io/simple-website/)

---

## ✨ Features
- 📝 Student registration and login
- 📚 Course list loaded from the database
- 🔎 Course details page
- ➕ Admin form to add new courses
- 🗒️ Simple sticky notes page

## 🛠️ Tech Stack
PHP · MySQL · HTML · CSS · JavaScript

## 📂 Project Structure
| File | Description |
|---|---|
| `index.html` | Landing page (static preview) |
| `index.php`, `home.php` | Home pages with course list |
| `register.php` | Student registration |
| `coursedetails.php`, `display.php` | Course details and listing |
| `formcourse.php`, `Up.php` | Add / update courses |
| `connect*.php`, `config*.php` | Database connection settings |
| `studentassistant.sql` | Database schema: `courses`, `students` |
| `stu.sql`, `team.sql` | Extra tables: contact form, staff |

## ▶️ Run Locally
1. Install [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
2. Copy the project into the `htdocs` folder
3. Create a database named `studentassistant` and import `studentassistant.sql` in phpMyAdmin
4. Open `http://localhost/simple-website/index.php`

> GitHub Pages only shows the static front end; the PHP pages need a local server.

## 👩‍💻 Author
**Rimas Abdulrhman** · [GitHub](https://github.com/RimasADev)
