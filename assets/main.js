document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('title-search');
    const movieContainer = document.querySelector('.movie-container');

    if (!searchInput || !movieContainer) return;

    // Store original movies in case search input is empty
    const originalHTML = movieContainer.innerHTML;

    searchInput.addEventListener('input', () => {
        const query = searchInput.value.trim();

        if (query === '') {
            // If search box is empty, restore original movie list
            movieContainer.innerHTML = originalHTML;
            return;
        }

        fetch(`search.php?q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                movieContainer.innerHTML = '';

                if (data.length === 0) {
                    movieContainer.innerHTML = '<p>No movies found</p>';
                    return;
                }

                data.forEach(m => {
                    const div = document.createElement('div');
                    div.className = 'movie-card';
                    div.style.cssText = "border:1px solid #ccc; padding:10px; width:200px; transition:transform 0.2s; cursor:pointer;";
                    div.onmouseover = () => div.style.transform = 'scale(1.05)';
                    div.onmouseout = () => div.style.transform = 'scale(1)';
                    div.onclick = () => window.location.href = `view.php?id=${m.id}`;

                    div.innerHTML = `
                        <img src="../uploads/${m.image}" alt="${m.title}" style="width:100%; height:300px; object-fit:cover;"><br>
                        <strong>${m.title}</strong> (${m.year})<br>
                        Rating: ${m.rating}<br>
                        Genre: ${m.genre}<br>
                        <p>${m.description.length > 60 ? m.description.substr(0,60)+'...' : m.description}</p>
                    `;
                    movieContainer.appendChild(div);
                });
            })
            .catch(err => console.error('Error fetching movies:', err));
    });
});