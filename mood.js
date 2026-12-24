async function ambilMood() {
  const daftarMood = document.getElementById("daftarMood");
  const pesan = document.getElementById("pesan");
  const token = document.getElementById("token").value.trim();

  if (!token) {
    pesan.textContent = "Token API wajib diisi.";
    return;
  }

  pesan.textContent = "Memuat data...";
  daftarMood.innerHTML = "";

  try {
    const response = await fetch("api/mood.php", {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    const data = await response.json();

    if (!response.ok) {
      throw new Error(data.pesan || "Gagal mengambil data");
    }

    data.forEach((mood) => {
      const baris = document.createElement("tr");

      const kolomId = document.createElement("td");
      kolomId.textContent = mood.mood_id;

      const kolomNama = document.createElement("td");
      kolomNama.textContent = mood.mood_name;

      const kolomEmoji = document.createElement("td");
      kolomEmoji.textContent = mood.mood_emoji;

      const kolomDeskripsi = document.createElement("td");
      kolomDeskripsi.textContent = mood.description || "-";

      baris.append(kolomId, kolomNama, kolomEmoji, kolomDeskripsi);
      daftarMood.appendChild(baris);
    });

    pesan.textContent = "Data mood berhasil dimuat!";
  } catch (error) {
    pesan.textContent = "Error: " + error.message;
  }
}
