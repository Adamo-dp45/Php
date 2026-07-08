import Button from "bootstrap/js/src/button"
import Collapse from "bootstrap/js/src/collapse"
import Alert from 'bootstrap/js/src/alert'
import Carousel from 'bootstrap/js/src/carousel'
import Dropdown from 'bootstrap/js/src/dropdown'
import Modal from 'bootstrap/js/src/modal'
import Offcanvas from 'bootstrap/js/src/offcanvas'
import Tab from 'bootstrap/js/src/tab'

/* Select
 */
function debounce(callback, delay) {
    let timer;
    return function(){
        let args = arguments
        let context = this
        clearTimeout(timer)
        timer = setTimeout(function(){
            callback.apply(context, args)
        }, delay)
    }
}

class LinkedSelect {

    /**
     * @param {HTMLSelectElement} $select
     */
    constructor ($select) {
        this.$select = $select
        this.$target = document.querySelector(this.$select.dataset.target)
        this.$placeholder = this.$target.firstElementChild /*
            - 'firstElementChild' le premier élément des options
        */
        this.onChange = debounce(this.onChange.bind(this), 500)
        this.$loader = null
        this.cache = {} // Pour garder en cache des appels déjà faites
        this.$select.addEventListener('change', this.onChange) /*
            - L'évènement 'this' fait référence au sujet de l'élément le select donc si on veut qu'il fasse référence à la class on doit '.bind(this)' sur notre fonction
        */
    }

    /**
     * Va se déclenché au changement de valeur d'un select
     * @param {Event} e
     */
    onChange (e) {
        if(e.target.value === '0') {
            return
        }
        this.loadOptions(e.target.value, (options) => { /*
                - La fonction flèché pour que 'this' garde le context
            */
            this.$target.innerHTML = options
            this.$target.insertBefore(this.$placeholder, this.$target.firstChild) // 'firstChild' pour que le premier élément soit sélectionner
            this.$target.selectedIndex = 0
            this.$target.style.display = null
        })
    }

    /**
     *
     * @param {string} id
     * @param callback
     */
    loadOptions (id, callback) { /*
            - On utilise un callback car cette fonction est 'async' à cause du 'request.onload'
        */
        if(this.cache[id]) {
            callback(this.cache[id])
            return
        }
        this.showLoader()
        let request = new XMLHttpRequest()
        request.open('GET', this.$select.dataset.source.replace('$id', id), true)
        request.onload = () => {
            if(request.status >= 200 && request.status < 400) {
                let data = JSON.parse(request.responseText)
                let options = data.reduce(function (acc, option) { /*
                        - Va accumuler chacune des options
                    */
                    return acc + '<option value="' + option.value + '">' + option.label + '</option>'
                }, '')
                this.cache[id] = options
                this.hideLoader()
                callback(options)
            } else {
                alert('Impossible de charger la liste')
            }
        }
        request.onerror = function () {
            alert('Impossible de charger la liste')
        }
        request.send()
    }

    /**
     * Permet de charger ou d'afficher un loader
     */
    showLoader () {
        this.$loader = document.createTextNode('Chargement...')
        this.$target.parentNode.appendChild(this.$loader)
    }

    /**
     * Permet de masqer un loader
     */
    hideLoader () {
        if(this.$loader !== null) {
            this.$loader.parentNode.removeChild(this.$loader)
            this.$loader = null
        }
    }
}

let $selects = document.querySelectorAll('.linked-select')
$selects.forEach(function ($select) {
    new LinkedSelect($select)
})

/* Animation flip
 */
let cards = Array.from(document.querySelectorAll('.js-flip'))

cards.forEach((card) => {
    card.addEventListener('click', function () {
        let flip = new Flip()
        flip.read(cards)
        flip.remove([card]) // Ou.. plutôt que 'card.parentNode.removeChild(card)'
        // card.classList.toggle('big') -- Au cas je veut faire autre chose que de supprimer l'élément
        cards = cards.filter(c => c !== card) // On supprime la card cliqué
        flip.play(cards)
    })
})

const btnFlip = document.querySelector('#btn')
if(btnFlip !== null) {
    btnFlip.addEventListener('click', async function () {
        const response = await fetch('/ajax').then(r => r.text())
        const newCards = Array.from(document.createRange().createContextualFragment(response).querySelectorAll('.js-flip')) // Pour avoir des fragments en utilisant la class '.card'
        let flip = new Flip()
        flip.replace(cards, newCards)
    })
}

class Flip {

    constructor () {
        this.duration = 500
        this.positions = {}
    }

    /**
     * Pour mémoriser la position de nos éléments
     *
     * @param {HTMLElement[]} elements
     */
    read(elements) {
        elements.forEach(element => {
            const id = element.getAttribute('id')
            this.positions[id] = element.getBoundingClientRect()
        })
    }

    /**
     * Anime les éléments vers leur nouvelle position
     *
     * @param {HTMLElement[]} elements
     */
    play(elements) {
        elements.forEach(element => {
            const id = element.getAttribute('id')
            const newPosition = element.getBoundingClientRect()
            const oldPosition = this.positions[id]
            if(oldPosition === undefined) {
                element.animate([{
                    transform: `translate(0, -30px)`,
                    opacity: 0
                }, {
                    transform: 'none',
                    opacity: 1
                }], {
                    duration: this.duration,
                    easing: 'ease-in-out',
                    fill: 'both'
                })
                return
            }
            const deltaX = oldPosition.x - newPosition.x
            const deltaY = oldPosition.y - newPosition.y
            const deltaW = oldPosition.width / newPosition.width /*
                - On divise ici car lorsqu'on fera une transformation le scale prend un pourcentage
            */
            const deltaH = oldPosition.height / newPosition.height
            element.animate([
                {
                    transform: `translate(${deltaX}px, ${deltaY}px) scale(${deltaW}, ${deltaH})`
                }, 
                {
                    transform: 'none'
                }],
                {
                    duration: this.duration,
                    easing: 'ease-in-out',
                    fill: 'both'
                }
            )
        })
    }

    /**
     * Pour supprimer les éléments avec une animation
     *
     * @param {HTMLElement[]} elements
     */
    remove(elements) { /*
            - Le principe ici est de ne pas supprimé directement les éléments du 'dom' sinon on aura les effets d'animations mais on ne veut les gardés dans le 'dom' parcequ'il casse tout mon système de calc donc on vas prendre tous nos éléments et les plaçer à la fin épuis ensuite leur redonnées leurs positions initial avec le même principe et jouer l'animation
        */
        elements.forEach(element => element.parentNode.appendChild(element))
        elements.forEach(element => {
            const id = element.getAttribute('id')
            const newPosition = element.getBoundingClientRect() /*
                - On sépare le 'forEach' a cause du 'getBoundingClientRect' pour avoir de meilleur performence en lui disant de manipuler le 'dom' dans un premier temps et de calculer en 2ème
            */
            const oldPosition = this.positions[id]
            const deltaX = oldPosition.x - newPosition.x
            const deltaY = oldPosition.y - newPosition.y
            element.animate([
                {
                    transform: `translate(${deltaX}px, ${deltaY}px)`,
                    opacity: 1
                },
                {
                    transform: `translate(${deltaX}px, ${deltaY - 30}px)`,
                    opacity: 0
                }
            ],
                {
                    duration: this.duration,
                    easing: 'ease-in-out',
                    fill: 'both'
                }
            )
            window.setTimeout(function () {
                element.parentNode.removeChild(element)
            }, this.duration)
        })
    }

    /**
     * Permet de remplacer les éléments avec un effet d'animation
     *
     * @param {HTMLElement[]} oldElements
     * @param {HTMLElement[]} newElements
     */
    replace(oldElements, newElements) { /*
            - On place les nouveaux éléments au début et les anciens éléments après
        */
        const parent = oldElements[0].parentNode
        let removedElements = []
        this.read(oldElements)
        const newIds = newElements.map(e => {
            parent.appendChild(e)
            return e.getAttribute('id')
        })
        oldElements.forEach(e => {
            const id = e.getAttribute('id')
            if(newIds.includes(id)) {
                parent.removeChild(e)
            } else {
                removedElements.push(e)
            }
        })
        this.remove(removedElements)
        this.play(newElements)
    }
}

/* Meilisearch 'npm install meilisearch'
 */
/*
    import { MeiliSearch } from 'meilisearch'
    import movies from '../bin/movies.json'

    const client = new MeiliSearch({
        host: 'http://localhost:7700',
        -- apiKey: 'aSampleMasterKey'
    })
    client.index('movies').addDocuments(movies).then((res) => console.log(res))
*/