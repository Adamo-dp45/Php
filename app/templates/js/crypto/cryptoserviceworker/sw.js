self.addEventListener('install', e => {
    e.waitUntil(self.skipWaiting())
})

self.addEventListener('activate', e => {
    e.waitUntil(self.clients.claim());
})

const encoder = new TextEncoder()
const decoder = new TextDecoder()

const algo = {
    name: 'AES-GCM',
    length: 256,
    iv: encoder.encode('0000')
}

self.addEventListener('message', async e => {
    const client = e.source
    if(e.data.cmd === 'EncryptFile') {
        const encryptedFile = await crypto.subtle.encrypt(
            algo,
            await getKey(e.data.password),
            await  e.data.file.arrayBuffer()
        )
        const formData = new FormData()
        formData.append('file', new Blob([encryptedFile]))
        formData.append('filename', e.data.file.name)
        await fetch('/upload.php', {
            method: 'post',
            body: formData
        })
        client.postMessage({cmd: 'uploaded'})
    } else if (e.data.cmd === 'DecryptFile') {
        const href = e.data.file
        const hrefParts = href.split('/')
        const filename = hrefParts[hrefParts.length - 1]
        const response = await fetch(href)
        const data = await response.arrayBuffer()
        const file = await crypto.subtle.decrypt(
        algo,
        await getKey(e.data.password),
            data
        )
        client.postMessage({cmd: 'DownloadFile', file, filename})
    }
})

async function getKey (password) {
    const rawKey = await crypto.subtle.importKey(
        'raw',
        encoder.encode(password),
        {name: 'PBKDF2'},
        false,
        ['deriveBits', 'deriveKey']
    )
    return await crypto.subtle.deriveKey(
        {
            name: 'PBKDF2', salt: encoder.encode('0000'),
            iterations: 1000,
            hash: {name: 'SHA-1'}
        },
        rawKey,
        algo,
        true,
        ['encrypt', 'decrypt']
    )
}