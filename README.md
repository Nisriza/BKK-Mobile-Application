## Programming and Database Connection

For this BKK Mobile group project, my friend and I worked together on the programming part. We connected the MIT App Inventor app to a MySQL database, and also handled the screen design and button functions.

**What we did**
- Designed the app screens in MIT App Inventor (labels, text boxes, and buttons).
- Set up the button click blocks (e.g., Login, Register/Save, Display, Search/Update/Delete).
- Used the MIT App Inventor **Web** component to send form data to PHP files on the server using POST.
- Created and tested the PHP files to receive the data, run SQL queries (INSERT/SELECT/UPDATE/DELETE), and return a response (such as `SUCCESS`, `ERROR`, or displayed data).

We learned how to do this from YouTube tutorials (MIT App Inventor + PHP + MySQL), without using AI help.

**How the connection works**
1. The user fills in the form in the app and taps a button.
2. The Web component sends the input to a PHP file URL (e.g., `http://<server-ip>/bkkmobile/login.php`) using POST.
3. The PHP file connects to the MySQL database (`connect.php`) and runs the required SQL command.
4. PHP sends back the result, and the app displays the response on the screen (label/notifier).
