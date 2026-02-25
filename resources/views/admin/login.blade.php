<form id="loginForm">
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Password">
    <button type="submit">Login</button>
</form>

<script>
document.getElementById('loginForm').onsubmit = async (e) => {
    e.preventDefault();

    const formData = new FormData(e.target);

    const res = await fetch('/api/admin/login', {
        method: 'POST',
        body: formData
    });

    const data = await res.json();

    if(data.success){
        localStorage.setItem('admin_token', data.token);
        window.location = '/admin/dashboard';
    } else {
        alert(data.message);
    }
};
</script>