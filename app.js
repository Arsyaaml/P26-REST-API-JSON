const API_URL = "api/mahasiswa.php";

const tokenInput = document.getElementById("token");
const daftar = document.getElementById("daftarMahasiswa");
const pesan = document.getElementById("pesan");

function headersAPI(json = false) {
  const headers = {
    Authorization: `Bearer ${tokenInput.value}`,
  };

  if (json) {
    headers["Content-Type"] = "application/json";
  }

  return headers;
}

function tampilPesan(teks) {
  pesan.textContent = teks;
}

async function muatData() {
  try {
    const response = await fetch(API_URL, {
      headers: headersAPI(),
    });

    const hasil = await response.json();

    if (!response.ok) {
      tampilPesan(hasil.pesan);
      return;
    }

    daftar.innerHTML = "";

    hasil.data.forEach((mhs) => {
      const tr = document.createElement("tr");

      [mhs.id, mhs.nama, mhs.nim, mhs.email].forEach((nilai) => {
        const td = document.createElement("td");
        td.textContent = nilai;
        tr.appendChild(td);
      });

      const aksi = document.createElement("td");

      const btnEdit = document.createElement("button");
      btnEdit.textContent = "Ubah";
      btnEdit.addEventListener("click", () => ubahData(mhs));

      const btnHapus = document.createElement("button");
      btnHapus.textContent = "Hapus";
      btnHapus.addEventListener("click", () => hapusData(mhs.id));

      aksi.append(btnEdit, btnHapus);
      tr.appendChild(aksi);

      daftar.appendChild(tr);
    });

    tampilPesan("Data mahasiswa berhasil dimuat.");
  } catch (error) {
    tampilPesan("Gagal menghubungi server.");
  }
}

document
  .getElementById("formMahasiswa")
  .addEventListener("submit", async function (e) {
    e.preventDefault();

    const data = {
      nama: document.getElementById("nama").value,
      nim: document.getElementById("nim").value,
      email: document.getElementById("email").value,
    };

    const response = await fetch(API_URL, {
      method: "POST",
      headers: headersAPI(true),
      body: JSON.stringify(data),
    });

    const hasil = await response.json();

    tampilPesan(hasil.pesan);

    if (response.ok) {
      this.reset();
      muatData();
    }
  });

async function ubahData(mhs) {
  const emailBaru = prompt("Masukkan email baru:", mhs.email);

  if (emailBaru === null) return;

  const data = {
    nama: mhs.nama,
    nim: mhs.nim,
    email: emailBaru,
  };

  const response = await fetch(`${API_URL}?id=${mhs.id}`, {
    method: "PUT",
    headers: headersAPI(true),
    body: JSON.stringify(data),
  });

  const hasil = await response.json();

  tampilPesan(hasil.pesan);

  if (response.ok) muatData();
}

async function hapusData(id) {
  if (!confirm("Yakin ingin menghapus mahasiswa ini?")) return;

  const response = await fetch(`${API_URL}?id=${id}`, {
    method: "DELETE",
    headers: headersAPI(),
  });

  const hasil = await response.json();

  tampilPesan(hasil.pesan);

  if (response.ok) muatData();
}

document.getElementById("btnMuat").addEventListener("click", muatData);
