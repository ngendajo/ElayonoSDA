const amakuruData = [
  {
    umutwe: "Amateraniro y' ivugabutumwa 05/09-20/09/2025",
    igihimba: "Aya ni amavuna yabereye mubusitani bwa Elayono ayobowe n' umubwiriza Bararendeza Augustin. Yari afite insangayamatsiko ivuga ngo BYUKA URABAGIRANE ",
    ifoto: "images/Amavuna.jpeg",
    igihe: "2025-08-05 14:30"
  },
  {
    umutwe: "Amateraniro y' umuryango no kwizihiza umunsi mukuru wa Pasteur",
    igihimba: "Tariki 11/10/2025 hari iteraniro ryiza ry' umuryango aho twafashwaga n' umuryango umugabo n' umugore we kandi umugabo ni Pasteur. Hakomerejeho ko kwifuriza aba Pasteur gukomezwa n' Imana mumurimo bakora.",
    ifoto: "images/abizera2.jpg",
    igihe: "2025-08-06 09:15"
  },
  {
    umutwe: "Icyiciro cyabana cyakiriye abana kuwa 31/08/2025",
    igihimba: "Wari umuhango mwiza ubwo hakirwaga abana abandi babaririmbira yari Isabato inejeje",
    ifoto: "images/Kwakira abana.jpeg",
    igihe: "2025-08-07 11:00"
  },
  {
    umutwe: "Ubutabazi bwakozwe n' abasore",
    igihimba: "Umusore mu Ivugabutumwa ni ingezi cyane. ",
    ifoto: "images/abasoreUbutabazi.jpeg",
    igihe: "2025-08-07 11:00"
  }
];

function shyiraAmakuruKuRubuga() {
  const container = document.getElementById('amakuru-container');

  amakuruData.forEach(inkuru => {
    const card = document.createElement('div');
    card.className = 'news-card';

    card.innerHTML = `
      <img src="${inkuru.ifoto}" alt="Ifoto y'inkuru">
      <div class="news-content">
        <div class="news-title">${inkuru.umutwe}</div>
        <div class="news-body">${inkuru.igihimba}</div>
        <div class="news-time">Igihe: ${formatTime(inkuru.igihe)}</div>
      </div>
    `;

    container.appendChild(card);
  });
}

function formatTime(timeStr) {
  const date = new Date(timeStr);
  return date.toLocaleString('rw-RW', {
    weekday: 'short',
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

shyiraAmakuruKuRubuga();
