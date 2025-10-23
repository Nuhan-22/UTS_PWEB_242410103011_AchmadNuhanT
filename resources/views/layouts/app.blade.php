<style>
/* Hilangkan karakter rusak di atas/bawah tampilan */
body {
    overflow-x: hidden;
}

/* Sembunyikan karakter rusak seperti "�" */
body::before,
body::after {
    content: "";
    display: none;
}
</style>
