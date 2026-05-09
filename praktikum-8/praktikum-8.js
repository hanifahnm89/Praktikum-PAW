function tampilkanSalam() {
    let sekarang = new Date();
    let jam = sekarang.getHours()

    let teks = "";

    if (jam >= 0 && jam <= 10) {
        teks = "SELAMAT PAGI";
    } else if (jam >= 11 && jam <= 13) {
        teks = "SELAMAT SIANG";
    } else if (jam >= 14 && jam <= 17) {
        teks = "SELAMAT SORE";
    } else {
        teks = "SELAMAT PETANG";
    }

    document.getElementById("greeting").innerHTML = teks;
}

tampilkanSalam();