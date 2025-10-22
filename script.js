const baseURL = "clan-proxy.php";
const clanContainer = document.getElementById("clan-container");

const clanTags = [
  "#LQLLVC2G",
  "#2P8UR8PY",
  "#28QR9",
  "#2JQYGPC9J",
  "#8GRPYY",
  "#9U0YVYR"
];

async function fetchClan(tag) {
  try {
    const res = await fetch(`${baseURL}?tag=${encodeURIComponent(tag)}`);
    if (!res.ok) throw new Error("Clan tidak ditemukan: " + tag);
    return await res.json();
  } catch (err) {
    console.error(err);
    return null;
  }
}

function createClanCard(clan) {
  const card = document.createElement("div");
  card.classList.add("clan-card");
  card.innerHTML = `
    <div class="clan-banner" style="background-image: url('${clan.badgeUrls.medium}')"></div>
    <div class="clan-info">
      <h3>${clan.name}</h3>
      <p><strong>Tag:</strong> ${clan.tag}</p>
      <p><strong>Level:</strong> ${clan.clanLevel}</p>
      <p><strong>Anggota:</strong> ${clan.members}/50</p>
      <p><strong>War Wins:</strong> ${clan.warWins ?? "?"}</p>
      <p><strong>War Win Streak:</strong> ${clan.warWinStreak ?? "?"}</p>
      <p><strong>Capital Hall:</strong> ${clan.clanCapital?.capitalHallLevel ?? "?"}</p>
    </div>
  `;
  return card;
}

async function loadAllClans() {

  clanContainer.innerHTML = `<p class="loading">Memuat data clan...</p>`;
  const results = [];

  for (const tag of clanTags) {
    const clan = await fetchClan(tag);
    if (clan) results.push(clan);
  }

  clanContainer.innerHTML = "";
  if (results.length === 0) {
    clanContainer.innerHTML = `<p>Tidak ada data clan ditemukan.</p>`;
    return;
  }

  results.forEach(clan => {
    const card = createClanCard(clan);
    clanContainer.appendChild(card);
  });
}

loadAllClans();