<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Test API ya Malipo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f4f4f4; }
        .card { background: white; padding: 20px; max-width: 400px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, button { width: 100%; padding: 10px; margin-top: 10px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; cursor: pointer; font-weight: bold; }
        #status { margin-top: 15px; padding: 10px; display: none; border-radius: 4px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Fanya Malipo</h2>
    <form id="paymentForm">
        <label>Namba ya Simu:</label>
        <input type="text" id="phone" placeholder="0712345678" required>

        <label>Kiasi (TZS):</label>
        <input type="number" id="amount" placeholder="5000" required>

        <button type="submit">Lipa Sasa</button>
    </form>

    <div id="status"></div>
</div>

<script>
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const phone = document.getElementById('phone').value;
    const amount = document.getElementById('amount').value;
    const statusDiv = document.getElementById('status');
    let pattern = /^(0|\+?255)[67]\d{8}$/;

    const validatePhoneNumber = () => pattern.test(phone);

    if(!validatePhoneNumber()){
        statusDiv.style.display = 'block';
        statusDiv.style.background = '#e2e3e5';
        statusDiv.innerHTML = "Namba ya simu si sahihi";
    }else{

    // Tuma data kwenda kwenye Backend (pay.php)
    fetch('pay.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `phone=${phone}&amount=${amount}`
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'SUCCESS') {
            statusDiv.style.background = '#d4edda';
            statusDiv.innerHTML = `<strong>Hongera!</strong> ${data.message} <br> Trans ID: ${data.transaction_id}`;
        } else {
            statusDiv.style.background = '#f8d7da';
            statusDiv.innerHTML = `<strong>Kosa:</strong> ${data.message}`;
        }
    })
    .catch(error => {
        statusDiv.style.background = '#f8d7da';
        statusDiv.innerHTML = "Imefeli kuunganisha na Server.";
    });
}
});
</script>

</body>
</html>