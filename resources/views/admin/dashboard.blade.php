<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f4f6f9;
        }

        .header {
            background: #111827;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
        }

        .sidebar {
            width: 220px;
            background: #1f2937;
            color: white;
            height: 100vh;
            position: fixed;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #374151;
            color: white;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .logout {
            cursor: pointer;
            color: #f87171;
        }
    </style>
</head>

<body>

<div class="sidebar">
    <a href="/admin/dashboard">Dashboard</a>
    <a href="#">Properties</a>
    <a href="#">Agents</a>
    <a href="#">Users</a>
    <a onclick="logout()" class="logout">Logout</a>
</div>

<div class="content">

    <div class="header">
        <div>Real Estate Admin</div>
        <div id="adminName"></div>
    </div>

    <h2>Dashboard</h2>

    <div class="card">
        Welcome to Admin Panel
    </div>

</div>

<script>
const token = localStorage.getItem('admin_token');

if(!token){
    window.location = "/admin";
}

// load admin info
fetch("/api/admin/dashboard", {
    headers: {
        "Authorization": "Bearer " + token
    }
})
.then(res => {
    if(res.status === 401){
        localStorage.removeItem('admin_token');
        window.location = "/admin";
    }
    return res.json();
})
.then(data => {
    if(data.admin){
        document.getElementById("adminName").innerText = data.admin.name;
    }
});

function logout(){
    localStorage.removeItem("admin_token");
    window.location = "/admin";
}
</script>

</body>
</html>