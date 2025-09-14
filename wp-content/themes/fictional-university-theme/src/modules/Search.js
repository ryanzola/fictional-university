import axios from "axios"

class Search {
  constructor() {
    this.addSearchHTML();
    this.overlay = document.querySelector(".search-overlay")
    this.searchButton = document.querySelectorAll(".js-search-trigger")
    this.closeButton = document.querySelector(".search-overlay__close")
    this.searchInput = document.querySelector("#search-term")
    this.elResults = document.querySelector(".search-overlay__results")
    this.events()

    this.isOverlayOpen = false;
    this.isSpinnerVisible = false;
    this.timer;
  }

  events() {
    this.searchButton.forEach(el => {
      el.addEventListener("click", e => {
        e.preventDefault()
        this.openOverlay()
      })
    })

    this.closeButton.addEventListener("click", () => this.closeOverlay())
    this.searchInput.addEventListener("input", (e) => this.typingLogic(e))
    document.addEventListener("keydown", (e) => this.keyPressDispatcher(e))
  }

  openOverlay() {
    this.overlay.classList.add("search-overlay--active")
    document.body.classList.add("body-no-scroll")
    this.isOverlayOpen = true;
    setTimeout(() => this.searchInput.focus(), 301)

    return false;
  }

  closeOverlay() {
    this.overlay.classList.remove("search-overlay--active")
    document.body.classList.remove("body-no-scroll")
    this.searchInput.value = ''
    this.elResults.innerHTML = ''
    this.elResults.innerHTML = ''
    this.isSpinnerVisible = false;
    this.isOverlayOpen = false;
    setTimeout(() => this.searchInput.blur(), 301)
  }

  typingLogic(e) {
    clearTimeout(this.timer)
    const value = e.currentTarget.value
    // if value is empty, reset results
    if (!value) {
      this.isSpinnerVisible = false;
      this.elResults.innerHTML = ''
      return;
    }

    if (!this.isSpinnerVisible) {
      this.elResults.innerHTML = '<div class="spinner-loader"></div>'
      this.isSpinnerVisible = true;
    }

    this.timer = setTimeout(() => this.getResults(value), 750)
  }

  async getResults(value) {
    if (!value) return;

    try {
      const response = await axios.get(universityData.root_url + "/wp-json/university/v1/search?term=" + this.searchInput.value)
      const results = response.data
      this.elResults.innerHTML = `
        <div class="row">
          <div class="one-third">
            <h2 class="search-overlay__section-title">General Information</h2>
            ${results['general_info'].length
          ? `<ul class="link-list min-list">
                ${results['general_info'].map(result => `<li>
                    <a href="${result.permalink}">
                      ${result.title}
                    </a>
                    ${result.post_type === 'post'
              ? `by ${result.author_name}`
              : ""
            }
                  </li>`
          ).join('')}
              </ul>`
          : ``
        }
          </div>
          <div class="one-third">
            <h2 class="search-overlay__section-title">Programs</h2>
            ${results['programs'].length
          ? `<ul class="link-list min-list">
                ${results['programs'].map(result => `<li>
                    <a href="${result.permalink}">
                      ${result.title}
                    </a>
                  </li>`
          ).join('')}
              </ul>`
          : `No programs match that search. <a href="${universityData.root_url}/programs">View all programs</a>`
        }
  
            <h2 class="search-overlay__section-title">Professors</h2>
            ${results['professors'].length
          ? `<ul class="professor-cards">
                ${results['professors'].map(result => `
                  <li class="professor-card__list-item">
                    <a class="professor-card" href="${result.permalink}">
                      <img class="professor-card__image" src="${result.image}">
                      <span class="professor-card__name">${result.title}</span>
                    </a>
                  </li>
                `
          ).join('')}
              </ul>`
          : `No professors match that search.`
        }
          </div>
          <div class="one-third">
            <h2 class="search-overlay__section-title">Campuses</h2>
            ${results['campuses'].length
          ? `<ul class="link-list min-list">
                ${results['campuses'].map(result => `<li>
                    <a href="${result.permalink}">
                      ${result.title}
                    </a>
                  </li>`
          ).join('')}
              </ul>`
          : `No campuses match that search. <a href="${universityData.root_url}/campuses">View all campuses</a>`
        }
  
            <h2 class="search-overlay__section-title">Events</h2>
            ${results['events'].length
          ? results['events'].map(result => `
                  <div class="event-summary">
                    <a class="event-summary__date t-center" href="${result.permalink}">
                      <span class="event-summary__month">
                        ${result.month}
                      </span>
                      <span class="event-summary__day">
                        ${result.day}
                      </span>
                    </a>
                    <div class="event-summary__content">
                      <h5 class="event-summary__title headline headline--tiny"><a href="${result.permalink}">${result.title}</a></h5>
                      <p>${result.description} <a href="${result.permalink}" class="nu gray">Learn more</a></p>
                    </div>
                  </div>
                `
          ).join('')
          : `No events match that search. <a href="${universityData.root_url}/events">View all events</a>`
        }
          </div>
        </div>
      `

      this.isSpinnerVisible = false;
    } catch (e) {
      console.error(e);
    }

  }

  keyPressDispatcher(e) {
    if (
      e.code === "KeyS" &&
      !this.isOverlayOpen &&
      e.target.tagName !== "INPUT" &&
      e.target.tagName !== "TEXTAREA"
    ) {
      this.openOverlay();
    }

    if (e.code === "Escape" && this.isOverlayOpen) {
      this.closeOverlay()
    }
  }

  addSearchHTML() {
    document.body.insertAdjacentHTML(
      "beforeend",
      `
        <div class="search-overlay">
          <div class="search-overlay__top">
            <div class="container">
              <i class="fa fa-search search-overlay__icon" aria-hidden="true"></i>
              <input type="text" id="search-term" class="search-term" placeholder="What are you looking for?" autocomplete="off">
              <i class="fa fa-window-close search-overlay__close" aria-hidden="true"></i>
            </div>
          </div>
          <div class="container">
            <div class="search-overlay__results"></div>
          </div>
        </div>
      `
    )
  }
}

export default Search