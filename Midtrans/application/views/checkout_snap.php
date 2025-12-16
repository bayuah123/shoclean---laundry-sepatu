<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="SB-Mid-client-3g_djuwKaHQ2wqvZ"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
</head>
<body>
    <form id="payment-form" method="post" action="<?= site_url('snap/finish') ?>">
        <input type="hidden" name="result_type" id="result-type" value="">
        <input type="hidden" name="result_data" id="result-data" value="">
    </form>

    <button id="pay-button">Pay!</button>

    <script type="text/javascript">
        $('#pay-button').click(function (event) {
            event.preventDefault();
            $(this).attr("disabled", "disabled");

            $.ajax({
                url: '<?= site_url() ?>/snap/token',
                cache: false,
                success: function(data) {
                    console.log('token = '+data);

                    var resultType = document.getElementById('result-type');
                    var resultData = document.getElementById('result-data');

                    snap.pay(data, {
                        onSuccess: function(result){
                            resultType.value = 'success';
                            resultData.value = JSON.stringify(result);
                            $('#payment-form').submit();
                        },
                        onPending: function(result){
                            resultType.value = 'pending';
                            resultData.value = JSON.stringify(result);
                            $('#payment-form').submit();
                        },
                        onError: function(result){
                            resultType.value = 'error';
                            resultData.value = JSON.stringify(result);
                            $('#payment-form').submit();
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>
