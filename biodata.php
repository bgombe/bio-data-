<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/styles.css">
    <title>Data</title>
</head>
<body>
    <main>
         <h1 class="form-title">Employee Bio-Data form</h1>
        <form method="post" action ="">
        <div class="inputgroup">
            <i class="fas fa-user"></i>
            <input type="text" id="fname" name="fname" placeholder="Firstname" required>
            <label for="fname">Firstname</label>
        </div>
        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" id="lname" name="lname" placeholder="Lastname" required>
            <label for="lname">Lastname</label>
        </div>
        <div class="input-group">
            <i class="fas fa-address"></i>
            <input type="text" id="address" name="address" placeholder="address" required>
            <label for="address"> Address</label>
        </div>
        <div class="input-group">
            <i class="fas fa-mail"></i>
            <input type="text" id="email" name="email" placeholder="Email" required>
            <label for="email">Email</label>
         
        </div>
        <div class="input-group">
            <i class="fas fa-clock"></i>
            <select name="membership" id="membership" required>
                <option value="">Select Membership </option>
                <option value="duration">3 months</option>
                <option value="duration">6 months</option>
                <option value="duration">1 year</option>
                <option value="duration">2 years</option>
                <option value="duration">3 years</option>
                <option value="duration">4 years</option>
                <option value="duration">5 years</option>
                <option value="duration">life-time</option>
            </select>
            <label for="membership">Membership</label>
        </div>

        <button type="save">Save</button>
        <button type="reset">Reset</button>


        

    </form>
    </main>

  
      
</body>
</html>