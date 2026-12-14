$(document).ready(function () {
    // console.log("jQuery ON");
    uri=window.location.href;
    e=uri.split("=");
    // console.log("URI :" +uri+" e[1]:"+e[1]+" e[2]:"+e[2]);
    // let path = window.location.pathname;
    // let isDashboard = path.endsWith("index.php") && window.location.search === "";
    function resetTarifForm() {
        $("#tarif_form input[name='kd_tarif'], #tarif_form input[name='tarif'], #tarif_form select[name='tipe']").val("");
        $("input[name='status']").prop("checked", false);
        $("#tarif_form button").val("tarif_add");
        $("#tarif_form input[name='kd_tarif']").attr("disabled", false);
        $("#tarif_form input[type='hidden'][name='kd_tarif']").remove();
    }
    if (e[1]=="user" || e[1]=="user_edit&user"){
        //hide id
        $("#summary,#grafik,#user_add,#tarif_add,#tarif_list,#catat_meter_add,#catat_meter_list,#warga_list,#pilih_waktu").hide();
        if (e[1]=="user"){
            $("#summary,#grafik,#user_add").hide();
            $("#user_list")
        } else {
            $("#summary,#grafik,#user_list").hide();
            $("#user_add").show();
            // $("#user_form input, #user_form textarea").val('');
            //edit
            $("#user_form button").val('user_edit');
            //disable PK
            $("#user_form input[name='user']").attr("disabled",true);
            //hidden
            $("#user_form").append("<input type=hidden name=user value="+e[2]+">");
        }
        if ($("#alert-user").hasClass("alert-danger")) { // jika saat entri data ada error
            $("#user_list").hide();
            $("#user_add").show();
        } else if ($("#alert-user").hasClass("alert-success")) {
            $("#user_list").show();
            $("#user_add").hide();
        }
        //button
        $(".datatable-dropdown").append("<button type='button' class='btn btn-outline-success btn-sm float-start me-2'><i class='fas fa-user-plus text-success me-2'></i>User</button>");
        $(".datatable-dropdown button").click(function(){
            // console.log("in");
            $("#user_list").hide();
            $("#user_add").show();

            // Reset semua input, textarea, dan select
            $("#user_form input, #user_form textarea, #user_form select").val("");

            // Hapus input hidden jika ada
            $("#user_form input[type='hidden'][name='user']").remove();

            // Aktifkan kembali input username (yang text) DAN kosongkan nilainya
            $("#user_form input[name='user']").prop("disabled", false).val("");

            // Set tombol submit ke mode tambah
            $("#user_form button").val("user_add");

            // Update URL state
            window.history.pushState({}, '', '?p=user');
            // $("#user_list").hide();
            // $("#user_add").show();
            // window.history.pushState({}, '', '?p=user');
            // $("#user_form input[name='user']").attr("disabled",false);
            // $("#user_form input[type='hidden'][name='nama']").remove();
            // $("#user_form input[type='hidden'][name='nama'],#user_form input[name='pwd'],#user_form input[name='nama'],#user_form textarea[name='alamat'],#user_form input[name='kota'],#user_form input[name='tlp'], #user_form select[name='tipe'], #user_form select[name='status']").val("");
            // $("#user_form button").val('user_add');
            // $("#user_form input,#user_form textarea,#user_form select").val("");
            // $("button[name='tombol']").click(function () {
            //     // validasi bisa di sini juga kalau kamu pakai
            //     $("#user_add").hide();
            //     $("#user_list").show();
            //     window.history.pushState({}, '', '?p=user');
            // });

        })
        //membuat konfirmasi hapus dengan modal
        $("button[data-bs-toggle='modal']").click(function(){
            // console.log("hapus keluar modal");
            const user=$(this).attr('data-user');
            $("#myModal .modal-body").text("Yakin Hapus Data Username: "+user+"?");
            $(".modal-footer form").append("<input type=hidden name=user value="+user+">");
            $(".modal-footer button").val('user_hapus');
        })
    } else if (e[1]=="tarif" || e[1]=="tarif_edit&kd_tarif"){
        //hide id
        $("#summary,#grafik,#user_add,#user_list,#tarif_add,#catat_meter_add,#catat_meter_list,#warga_list,#pilih_waktu").hide();
        if (e[1]=="tarif"){
            $("#summary,#grafik,#tarif_add,#user_add,#user_list,#pilih_waktu").hide();
            $("#tarif_list").show();
        } else {
            $("#summary,#grafik,#tarif_list").hide();
            $("#tarif_add").show();
            // $("#user_form input").val('');
            //edit
            $("#tarif_form button").val('tarif_edit');
            //disable PK
            $("#tarif_form input[name='kd_tarif']").attr("disabled",true);
            //hidden
            $("#tarif_form").append("<input type=hidden name=kd_tarif value="+e[2]+">");
        }
        if ($("#alert-tarif").hasClass("alert-danger")) { // jika saat entri data ada error
            $("#tarif_list").hide();
            $("#tarif_add").show();
        } else if ($("#alert-tarif").hasClass("alert-success")) {
            $("#tarif_list").show();
            $("#tarif_add").hide();
        }
        const datatablesSimple = document.getElementById('tarif_table');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
        //button
        $(".datatable-dropdown").append("<button type='button' class='btn btn-outline-success btn-sm float-start me-2'><i class='fas fa-money-bill-transfer text-success me-2'></i>Tarif</button>");
        $(".datatable-dropdown button").click(function(){
            $("#tarif_add").show();
            $("#tarif_list").hide();
            resetTarifForm();
            $("button[name='tombol']").click(function () {
                // validasi bisa di sini juga kalau kamu pakai
                $("#tarif_add").hide();
                $("#tarif_list").show();
                window.history.pushState({}, '', '?p=tarif');
            });
        })
        //membuat konfirmasi hapus dengan modal
        $("button[data-bs-toggle='modal']").click(function(){
            // console.log("hapus keluar modal");
            kd_tarif=$(this).attr('data-kd_tarif');
            $("#myModal .modal-body").text("Yakin Hapus Kode Tarif: "+kd_tarif+"?");
            $(".modal-footer form").append("<input type=hidden name=kd_tarif value="+kd_tarif+">");
            $(".modal-footer button").val('tarif_hapus');
            window.history.pushState({}, '', '?p=tarif');
            if ($("#alert-tarif").hasClass("alert-danger")) { // jika saat entri data ada error
                $("#tarif_list").hide();
                $("#tarif_add").show();
            } else if ($("#alert-tarif").hasClass("alert-success")) {
                $("#tarif_list").show();
                $("#tarif_add").hide();
            }
            $(function () {
                if ($("#alert-tarif2.alert-danger").length > 0) {
                    $("#tarif_list").hide();
                    $("#tarif_add").show();
                }
            });
            setTimeout(function () {
                if ($("#alert-tarif2.alert-danger").length > 0) {
                    $("#tarif_list").hide();
                    $("#tarif_add").show();
                }
            }, 10);

        })
    } else if (e[1]=="catat_meter" || e[1]=="catat_meter_edit&no"){
        //hide id
        $("#summary,#grafik,#user_add,#user_list,#tarif_add,#catat_meter_add,#tarif_list,#warga_list,#pilih_waktu").hide();
        if (e[1]=="catat_meter"){
            $("#summary,#grafik,#tarif_add,#user_add,#user_list,#catat_meter_add,#warga_list,#pilih_waktu").hide();
            $("#catat_meter_list").show();
        } else {
            $("#summary,#grafik,#catat_meter_list").hide();
            $("#catat_meter_add").show();
            // $("#user_form input, #user_form textarea").val('');
            //edit
            $("#catat_meter_form button").val('catat_meter_edit');
            //disable PK
            $("#catat_meter_form input[name='no']").attr("disabled",true);
            //hidden
            $("#catat_meter_form").append("<input type=hidden name=no value="+e[2]+">");
            //disable PK
            // $("#catat_meter_form input[name='username']").attr("disabled",true);
            //hidden
            // $("#catat_meter_form").append("<input type=hidden name=username value="+e[2]+">");
        }
        if ($("#alert-meter").hasClass("alert-danger")) { // jika saat entri data ada error
            $("#catat_meter_list").hide();
            $("#catat_meter_add").show();
        } else if ($("#alert-meter").hasClass("alert-success")) {
            $("#catat_meter_add").hide();
            $("#catat_meter_list").show();
        } else if ($("#alert-meter2").hasClass("alert-success")) {
            $("#catat_meter_add").hide();
            $("#catat_meter_list").show();
        }
        const datatablesSimple = document.getElementById('catat_meter_table');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
        //button
        const allowedLevels = ["admin", "petugas"];
        if (allowedLevels.includes(userLevel)) {
            $(".datatable-dropdown").append("<button type='button' class='btn btn-outline-success btn-sm float-start me-2'><i class='fas fa-solid fa-square-plus text-success me-2'></i>Meter </button>");
            $(".datatable-dropdown button").click(function(){
                // console.log("in");
                $("#catat_meter_list").hide();
                $("#catat_meter_add").show();
                // $("#catat_meter_form input").val('');
                $("#catat_meter_form")[0].reset();
                $("#catat_meter_form input[name='status']").prop("checked", false);
                $("#catat_meter_form input, #catat_meter_form select").prop("disabled", false);
                $("#catat_meter_form input[type='hidden'][name='no']").remove();
                // Reset hanya field tertentu
                $("#catat_meter_form input[name='no']").val('');
                $("#catat_meter_form input[name='meter_awal']").val('');
                $("#catat_meter_form input[name='meter_akhir']").val('');
                $("#catat_meter_form select[name='username']").val('');
        
                // Ganti tombol submit kembali ke "meter_add"
                $("#catat_meter_form button").val("catat_meter_add");
                $("button[name='tombol']").click(function () {
                    // validasi bisa di sini juga kalau kamu pakai
                    $("#tarif_add").hide();
                    $("#tarif_list").show();
                    window.history.pushState({}, '', '?p=catat_meter');
                });
            })
        }
        
        //membuat konfirmasi hapus dengan modal
        $("button[data-bs-toggle='modal']").click(function(){
            // console.log("hapus keluar modal");
            no=$(this).attr('data-no');
            $("#myModal .modal-body").text("Yakin Hapus Nomor: "+no+"?");
            $(".modal-footer form").append("<input type=hidden name=no value="+no+">");
            $(".modal-footer button").val('catat_meter_hapus');
        })
        
    } else if (e[1]=="pemakaian"){
        //hide id
        $("#summary,#grafik,#user_add,#user_list,#tarif_add,#catat_meter_add,#tarif_list,#catat_meter_add,#catat_meter_list,#pilih_waktu").hide();
        if (e[1]=="pemakaian"){
            $("#summary,#grafik,#tarif_add,#user_add,#user_list,#catat_meter_add,#pilih_waktu").hide();
            $("#warga_list").show();
        }
        const datatablesSimple = document.getElementById('warga_table');
        if (datatablesSimple) {
            new simpleDatatables.DataTable(datatablesSimple);
        }
    } else {
        $("#user_list,#user_add,#tarif_list,#tarif_add,#catat_meter_add,#catat_meter_list,#warga_list").hide();
        $("#pilih_waktu select[name='pilih_waktu']").on("change", function () {
        const bln = $(this).val();
        const level = userLevel;

        $.ajax({
            type: "post",
            url: "../assets/ajax.php",
            data: { p: "dashboard", t: bln, l: level, y: user },
            dataType: "json",
        })
        .done(function (d) {
            const format = new Intl.NumberFormat('id-ID', { style: 'decimal' });

            if (level === "admin" || level === "petugas") {
                const pelanggan = d.summary.jml_pelanggan;
                const sdh_dicatat = d.summary.sdh_dicatat;
                const blm_dicatat = pelanggan - sdh_dicatat;

                $("#summary .bg-primary h1").text(pelanggan);
                $("#summary .bg-success h1").text(sdh_dicatat);
                $("#summary .bg-danger h1").text(blm_dicatat);
                $("#summary .bg-warning h1").text(format.format(d.summary.jml_pemakaian));
            }

            else if (level === "bendahara") {
                $("#summary .bg-primary h1").text(d.summary.jml_pelanggan);
                $("#summary .bg-warning h1").text(format.format(d.summary.jml_tagihan));
                $("#summary .bg-success h1").text(d.summary.jml_lunas);
                $("#summary .bg-danger h1").text(d.summary.jml_belum);
            }

            else if (level === "warga") {
                const warga = d.summary;

                if (bln === "") {
                    $("#summary .bg-primary h1").text(warga.tgl_lengkap);
                    $("#summary .bg-primary #smtxt").text("Pencatatan Terakhir : " + warga.waktu);
                    $("#summary .bg-primary .ms-3").hide();
                    $("#summary .bg-warning h1").text(format.format(warga.total_pemakaian));
                    $("#summary .bg-success h1").text(format.format(warga.total_tagihan));
                    $("#summary .bg-danger h1").text(warga.status_global);
                } else {
                    $("#summary .bg-primary h1").text(warga.hari);
                    $("#summary .bg-primary #smtxt").text("Waktu Pencatatan");
                    $("#summary .bg-primary .ms-3").show().text(warga.waktu);
                    $("#summary .bg-warning h1").text(format.format(warga.pemakaian));
                    $("#summary .bg-success h1").text(format.format(warga.tagihan));
                    $("#summary .bg-danger h1").text(warga.status);
                }
            }
        function buatChartDanSubtotal(idCanvas, label, dataArray, warna = 'rgba(2,117,216,1)', jenis = 'bar', batasY = null, idSubtotal = null, satuan = '') {
        const sumbuX = dataArray.filter((_, i) => i % 2 === 0);
        const sumbuY = dataArray.filter((_, i) => i % 2 !== 0);

        if (idSubtotal) {
            const total = sumbuY.reduce((a, b) => a + Number(b), 0);
            const formatted = total.toLocaleString('id-ID');
            $(`#${idSubtotal}`).text(`(${formatted}${satuan})`);
        }

        const maxY = Math.max(...sumbuY);
        const batasAtas = batasY || Math.ceil(maxY * 1.1);

        const ctx = document.getElementById(idCanvas);
        new Chart(ctx, {
            type: jenis,
            data: {
                labels: sumbuX,
                datasets: [{
                label: label,
                backgroundColor: jenis === 'line' ? warna.replace("1)", "0.2)") : warna,
                borderColor: warna,
                fill: jenis === 'line',
                data: sumbuY,
                }],
            },
            options: {
                scales: {
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { maxTicksLimit: 6 }
                    }],
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            max: batasAtas,
                            maxTicksLimit: 5
                        },
                        gridLines: { display: true }
                    }]
                },
                legend: { display: false }
            }
        });
        // Set new default font family and font color to mimic Bootstrap's default styling
            Chart.defaults.global.defaultFontFamily = '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
            Chart.defaults.global.defaultFontColor = '#292b2c';

            // Pie Chart Example
            var ctxpie = document.getElementById("chartPie");
            var myPieChart = new Chart(ctxpie, {
            type: 'doughnut',
            data: {
                labels: ["Rumah", "Kost"],
                datasets: [{
                data: [d.pie.jumlah_kos, d.pie.jumlah_rt],
                backgroundColor: ['#007bff', '#dc3545'],
                }],
            },
        });
    }
        const g = d.grafik;

        buatChartDanSubtotal("batangw", "Pemakaian", g.pemakaianwarga, "rgba(2,117,216,1)", "bar",null, "subtotalpmw", " m³");
        buatChartDanSubtotal("garisw", "Tagihan", g.tagihanwarga, "rgba(255,193,7,1)", "line");
        buatChartDanSubtotal("batangsdhdicatat", "Sudah Dicatat", g.sdh_dicatat, "rgba(40,167,69,1)", "bar",25);
        buatChartDanSubtotal("batangblmdicatat", "Belum Dicatat", g.blm_dicatat, "rgb(220,53,69)", "bar",25);
        buatChartDanSubtotal("garistotalpms", "Pemasukan", g.tagihan_lunas, "rgba(255,193,7,1)", "line",null, "subtotalpms", " Rupiah");
        buatChartDanSubtotal("garistotalpm", "Pemakaian", g.pemakaian_total, "rgba(2,117,216,1)", "line",null, "subtotalpm", " m³");
        buatChartDanSubtotal("garistotaltg", "Tagihan", g.tagihan_total, "rgba(2,117,216,1)", "line",null, "subtotaltg", " Rupiah");
        buatChartDanSubtotal("batangsdhlunas", "Sudah Lunas", g.sdh_lunas, "rgba(40,167,69,1)", "bar",25);
        buatChartDanSubtotal("batangblmlunas", "Belum Lunas", g.blm_lunas, "rgb(220,53,69)", "bar",25);
        $("#subtotaltgw").text("(Rp " + Number(g.lunas).toLocaleString('id-ID') + ")");
        $("#blm_lunas").text("(Belum Lunas : Rp " + Number(g.belum_lunas).toLocaleString('id-ID') + ")");
        })
        .fail(function () {
            console.log("error saat ambil data dashboard");
        });
    });
        if (userLevel === "admin" || userLevel === "bendahara"){
            $("#pemakaianw,#tagihanw").hide();
            $("#pie,#totalpm,#totalpms,#totaltg,#sdhdicatat,#blmdicatat,#sdhlunas,#blmlunas").show();

        }
        else if (userLevel === "warga"){
            $("#pemakaianw,#tagihanw").show();
            $("#pie,#totalpm,#totalpms,#totaltg,#sdhdicatat,#blmdicatat,#sdhlunas,#blmlunas").hide();

        }
        else if (userLevel === "petugas"){
            $("#pie,#totalpm,#sdhdicatat,#blmdicatat").show();
            $("#totalpms,#totaltg,#sdhlunas,#blmlunas,#pemakaianw,#tagihanw").hide();
        }
        let now = new Date();
        let yyyy = now.getFullYear();
        let mm = ("0" + (now.getMonth() + 1)).slice(-2);
        let val = yyyy + "-" + mm;

        //  Hanya set & trigger kalau BUKAN warga
        if (userLevel !== "warga") {
            $("#pilih_waktu select[name='pilih_waktu']").val(val).trigger("change");
        } else {
            //  Kalau warga: biarin kosong, tapi tetap trigger buat manggil AJAX
            $("#pilih_waktu select[name='pilih_waktu']").val("").trigger("change");
        }

        $("#summary,#grafik").show();
    }
});