const el = (id) => document.getElementById(id);
let section = "movies";
let page = 1;

async function api(path, method = "GET", data) {
    const headers = {
        Accept: "application/json",
        "Content-Type": "application/json",
    };
    if (localStorage.cinemaToken)
        headers.Authorization = "Bearer " + localStorage.cinemaToken;
    const response = await fetch("/api/" + path, {
        method,
        headers,
        body: JSON.stringify(data),
    });
    if (response.status === 401 || response.status === 403) {
        localStorage.removeItem("cinemaToken");
        section = "movies";
        controls();
        throw new Error("Войдите в API. Проверьте email и пароль.");
    }
    if (!response.ok) throw new Error("Ошибка запроса " + response.status);
    return response.status === 204 ? null : response.json();
}

function controls() {
    const active = Boolean(localStorage.cinemaToken);
    el("credentials").style.display = active ? "none" : "grid";
    el("saved").disabled = el("exit").disabled = !active;
}

function card(movie) {
    const box = document.createElement("article");
    const link = document.createElement("a");
    link.className = "card";
    link.href = "/movies/" + encodeURIComponent(movie.slug);
    const poster = document.createElement("img");
    poster.src = movie.poster;
    poster.className = "card__poster";
    poster.alt = movie.title;
    const title = document.createElement("h3");
    title.textContent = movie.title + " · ★ " + movie.rating.avg;
    link.append(poster, title);
    box.append(link);
    if (movie.my) {
        const button = document.createElement("button");
        button.className = "pill";
        button.textContent = movie.my.is_favorite
            ? "Убрать из избранного"
            : "В избранное";
        button.onclick = run(async () => {
            await api(
                "movies/" + encodeURIComponent(movie.slug) + "/favorite",
                movie.my.is_favorite ? "DELETE" : "POST",
            );
            await load(section, page);
        });
        box.append(button);
    }
    return box;
}

async function load(view, number = 1) {
    controls();
    const { data, meta } = await api(view + "?page=" + number);
    if (!data.length && number > 1) return load(view, number - 1);
    section = view;
    page = number;
    el("films").replaceChildren(...data.map(card));
    el("message").textContent =
        (view === "movies" ? "Каталог" : "Избранное") +
        " · " +
        meta.total +
        " · Страница " +
        number;
    el("prev").disabled = page === 1;
    el("next").disabled = page >= meta.last_page;
}

function run(action) {
    return async (event) => {
        event?.preventDefault();
        try {
            await action();
        } catch (error) {
            el("message").textContent = error.message;
        }
    };
}

el("credentials").onsubmit = run(async () => {
    const result = await api(
        "login",
        "POST",
        Object.fromEntries(new FormData(el("credentials"))),
    );
    localStorage.cinemaToken = result.token;
    el("credentials").reset();
    await load("movies");
});
el("exit").onclick = run(async () => {
    await api("logout", "POST");
    localStorage.removeItem("cinemaToken");
    await load("movies");
});
el("saved").onclick = run(() => load("favorites"));
el("catalog").onclick = run(() => load("movies"));
el("prev").onclick = run(() => load(section, page - 1));
el("next").onclick = run(() => load(section, page + 1));
run(() => load("movies"))();
