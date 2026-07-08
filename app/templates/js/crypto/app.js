const form = document.querySelector('form')
const inputPassword = document.querySelector('#inputPassword')
const inputFile = document.querySelector('#inputFile')

const encoder = new TextEncoder()

const algo = {
    name: 'AES-GCM',
    length: 256
}

/**
 * Gestion du chiffrement à la volée des fichier lors de la soumission du formulaire
 */
form.addEventListener('submit', async e => {
    e.preventDefault()
    const file = inputFile.files[0]
    if (!file) {
        alert('Vous devez sélectionner un fichier')
        return;
    }
    const encryptedFile = await crypto.subtle.encrypt( // Pour chiffrer le fichier
        {...algo, iv: encoder.encode(file.name)},
        await getEncryptionKey(),
        await file.arrayBuffer()
    )
    const formData = new FormData()
    formData.append('file', new Blob([encryptedFile]), file.name)
    await fetch('/upload.php', {
        method: 'post',
        body: formData
    })
    form.reset()
    alert('Merci !')
})

/**
 * Pour déchiffrer des fichier
 */
document.querySelectorAll('.list-group a').forEach(a => {
    a.addEventListener('click', async e => {
        e.preventDefault()
        const href = a.getAttribute('href')
        const hrefParts = href.split('/')
        const filename = hrefParts[hrefParts.length - 1]
        const response = await fetch(href)
        const fileData = await response.arrayBuffer()
        const file = await crypto.subtle.decrypt( // Permet de déchiffrer
            {...algo, iv: encoder.encode(filename)},
            await getEncryptionKey(),
            fileData
        )
        downloadFile(file, filename)
    })
})

/**
 * @returns {Promise<CryptoKey>}
 */
async function getEncryptionKey () {
    const masterPassword = await crypto.subtle.importKey( // Permer d'importer une clé
        'raw', // Format de la clé
        encoder.encode(inputPassword.value), // Valeur de la clé, 'encoder' pour me retrouver avec un buffer
        {name: 'PBKDF2'}, // Algorithme utilisé
        false, // Clé non extraite
        ['deriveKey'] // Usage de la clé
    )
    return await crypto.subtle.deriveKey( // Pour créer une clé dériviée à partir de notre master password
        {
            name: 'PBKDF2',
            salt: encoder.encode(inputPassword.value.length), // Clé de salage et doit être unique
            iterations: 1000, // Nombre d'itération
            hash: {name: 'SHA-1'} // Hash
        },
        masterPassword,
        algo, // Algorithme pour la partie chiffrement
        false,
        ['encrypt', 'decrypt']
    )
}

/**
 * @param {ArrayBuffer} file
 * @param {string} filename
 */
function downloadFile (file, filename) {
    const a = document.createElement('a')
    a.href = window.URL.createObjectURL(new Blob([file]))
    a.download = filename
    a.click()
}