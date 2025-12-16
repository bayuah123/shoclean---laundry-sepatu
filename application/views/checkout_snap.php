<!DOCTYPE html>
<html>
<head>
    <title>checkout_snap</title>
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
                    url: '<?= site_url('snap/token') ?>',
                    method: 'POST',
                    data: {
                        transaksi_id: $('#transaksi_id').val()
                    },
                    success: function(data) {
                        var result = JSON.parse(data);
                        var snapToken = result.token;

                        snap.pay(snapToken, {
                            onSuccess: function(result) {
                                $('#token_id').val(result.token_id);
                                $('#payment-form').submit();
                            },
                            onPending: function(result) {
                                $('#token_id').val(result.token_id);
                                $('#payment-form').submit();
                            },
                            onError: function(result) {
                                console.log(result);
                            }
                        });
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus);
                        console.log(errorThrown);
                        console.log(jqXHR.responseText);
                    }
                });

        });
    </script>
</body>
</html>
