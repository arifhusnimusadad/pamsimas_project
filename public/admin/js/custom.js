$(document).ready(function () {
    $("#current_pwd").on("keyup", function () {
        var current_pwd = $(this).val();

        if (current_pwd.length > 0) {
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: 'POST',
                url: '/admin/check-current-password',
                data: { current_pwd: current_pwd },
                success: function (resp) {
                    console.log("Server response:", resp); // Debugging
                    
                    if (resp.status === "false") {
                        $("#verifyCurrentPwd").html("<span style='color: red;'>❌ Password Salah</span>");
                    } else if (resp.status === "true") {
                        $("#verifyCurrentPwd").html("<span style='color: green;'>✅ Password Benar</span>");
                    }
                },
                error: function (xhr) {
                    console.log("AJAX Error:", xhr.responseText);
                    alert("Terjadi kesalahan saat mengecek password.");
                }
            });
        } else {
            $("#verifyCurrentPwd").html(""); // Hapus pesan jika kosong
        }
    });
});
