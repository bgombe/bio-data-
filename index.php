<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <title>My Details</title>
</head>
<body>
    <header><h1>My Details</h1></header>
    <main>
        <form> 
              <h2 class="form-title">Please enter your details</h2>
              <form method="post" action="register.php">
             <div class="input-group">
            <i class="fas fa-building"></i>
            <select name="department" id="department" required>
                <option value="">Select Department</option>
                <option value="department">ABC</option>
                <option value="department">DEF</option>
                <option value="department">GHI</option>
                <option value="department">JKL</option>
            </select>
            
            <label for="department">Department</label>
        </div>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="name" name="username" required>
            <label for="name" id="name">Username</label>
        </div>
        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" required>
            <label for="password">Password</label>
        </div>
        <button type="submit" id="myBtn">Submit</button>
        <button type="reset">Reset</button>

        </form>
        
    </main>
    <script src="script.js"></script>
</body>
</html>
