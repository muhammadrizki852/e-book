<!DOCTYPE html>
<html>
<head>
    <title>Payment Midtrans</title>
</head>
<body>

<h2>Pembayaran E-Book</h2>

<button id="pay-button">Bayar Sekarang</button>

<script 
src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="{{ config('midtrans.clientKey') }}">
</script>

<script type="text/javascript">
document.getElementById('pay-button').onclick = function () {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
            alert("Pembayaran berhasil!");
            console.log(result);
        },
        onPending: function(result){
            alert("Menunggu pembayaran!");
            console.log(result);
        },
        onError: function(result){
            alert("Pembayaran gagal!");
            console.log(result);
        }
    });
};
</script>

</body>
</html>