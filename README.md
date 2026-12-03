# Task Manager
This program is a web-based personal task manager styled like a physical corkboard with color-coded sticky notes. Users can create accounts, sign in securely, organize tasks across time-based priority boards, filter by category, flag urgent items, and review completed tasks.

# Contributors
Ammar Akbar (101013645)  
Carter Edmunds (101027046)

# Project Goals
The goal of this project is to create a simple to understand task manager for daily use. To make the task manager feel intuitive, we went with a familiar layout using sticky notes on a corkboard. Each user creates their own accounts tied to their tasks, with the tasks stored in a database so that it can be accessed on any device. Users are given the ability to add, edit, complete, and delete tasks, making it simple for them to stay organised. To highlight the urgency of the various tasks, multiple features were implemented. The tasks were split into four boards depending on their deadlines with separate priorities and glows for overdue tasks or tasks marked as important. Categories were also added to make it easier for the user to navigate the site and see exactly the tasks they want to do. 

# Tools and Technologies
- PHP: Handles the login behind user login/sign up, form submissions, task filtering etc. Also uses PHP’s built in password hashing to encrypt the user data so no one else is able to access the data.  
- MySQL and PHPMyAdmin: accounts and task details (titles, descriptions, optional due dates/times, categories, completion status, and urgency) in two linked database tables (users and tasks).  
- HTML5/CSS: Builds the page layout and styling.
- XAMPP: Used to run the local web server during development 

# Challenges
- POST forms cause page reloads, preventing features such as the modals and filters, and page scroll from persisting when an action is performed. This was a major issue since it would send the user to the top of the page on any action, ruining the flow of the experience. To solve this, certain information is stored in the url as a query, such as the currently selected categories or if the completed modal is open. This ensures that this information is preserved after page reloads to allow for a seamless user experience.
- When creating tasks, some would be marked as overdue before the actual deadline. This was determined to be because the local server that was used for development had a different default timezone than the actual device. Since the overdue function checks the stored deadline against the computer's current time, the tasks would be marked overdue a few hours early. To fix this, the timezone was set to match Toronto’s before and actions were performed. In the future, it would be better to fetch the actual timezone of the device and use that instead of one default timezone.
- The biggest issue encountered was determining the optimal layout of the separate boards to provide the necessary information without becoming too overwhelming. The original layout consisted of the same boards for today and this week, but the later, no date, and completed boards spanned the horizontal length of the screen and were stacked right below the others. This seemed too messy so an idea was proposed to merge the three bottom boards into one slider to reduce noise. This had its own issues with differing board sizes, and potentially hiding important tasks. Finally, it was decided to move the completed board to its own modal as that is not as needed, while the later and no date boards used the same format of the other two.

# Local Setup
1. Download or clone this repository into your C:\xampp\htdocs\ folder (e.g., Task Manager).
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, create a database named task_manager, and run the SQL in db.sql to set up the users and tasks tables.
4. Visit http://localhost/Task%20Manager/login.php in your browser to sign up and start managing tasks.
