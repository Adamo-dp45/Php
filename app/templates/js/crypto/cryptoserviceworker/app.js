const inputPassword = document.querySelector('#inputPassword')
const inputFile = document.querySelector('#inputFile')
const button = document.querySelector('button')
const form = document.querySelector('form')
function callSW (cmd, data = {}) {
    return navigator.serviceWorker.ready.then((reg) => {
        reg.active.postMessage({
            cmd: cmd,
            ...data
        })
    })
}

/**
 *
 * @param {ArrayBuffer} file
 * @param {string} filename
 */
function downloadFile (file, filename) {
    const a = document.createElement('a')
    a.href = window.URL.createObjectURL(new Blob([file]))
    a.download = filename
    a.click()
}

inputFile.addEventListener('change', (e) => {
    if (inputFile.files.length > 0) {
        button.removeAttribute('disabled')
    } else {
        button.setAttribute('disabled', 'disabled')
    }
})

// --Dechiffrement
document.querySelectorAll('.list-group a').forEach(function (a) {
    a.addEventListener('click', async (e) => {
        e.preventDefault()
        const href = a.getAttribute('href')
        callSW('DecryptFile', {
            file: href,
            password: inputPassword.value
        })
    })
})

form.addEventListener('submit', (e) => {
    e.preventDefault()
    button.setAttribute('disabled', 'disabled')
    callSW('EncryptFile', {
        file: inputFile.files[0],
        password: inputPassword.value
    })
})

navigator.serviceWorker.addEventListener('message', e => {
    if (e.data.cmd === 'uploaded') {
        form.reset()
        alert('fichier uploadé avec succès')
    } else if (e.data.cmd === 'DownloadFile') {
        downloadFile(e.data.file, e.data.filename)
    }
})
