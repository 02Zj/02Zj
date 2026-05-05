<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: white;
            padding: 25px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
        }

        input {
            width: 95%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            background: #2196F3;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #1976D2;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .link {
            text-align: center;
            margin-top: 10px;
        }
         label {
            display: inline-flex;
            align-items: center; 
            gap: 10px;          
            cursor: pointer;   
            font-family: sans-serif;
            font-size: 14px;
            white-space: nowrap;
        }

        label input[type="checkbox"] {
            margin: 2; 
            flex-shrink: 1.5;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>Register</h2>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <input type="text" name="username" placeholder="Username" required>

        <input type="password" id="password" name="password" placeholder="Password" required>

        <label>
            <input type="checkbox" onclick="togglePassword()">
            <span>Show Password</span>
        </label>

        <button type="submit">Register</button>
    </form>

    <div class="link">
        <a href="/login">Already have an account?</a>
    </div>
</div>

<script>
function togglePassword() {
    let p = document.getElementById("password");
    p.type = p.type === "password" ? "text" : "password";
}
</script>

</body>
</html>