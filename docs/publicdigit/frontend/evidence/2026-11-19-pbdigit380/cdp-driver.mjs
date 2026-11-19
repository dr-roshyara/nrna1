import { spawn } from 'node:child_process'
import fs from 'node:fs'
const out = process.argv[2]
const chrome = spawn('google-chrome', ['--headless=new', '--remote-debugging-port=9333', '--no-first-run', '--no-default-browser-check', `--user-data-dir=${process.argv[3]}`, 'about:blank'], { stdio: 'ignore' })
const wait = (ms) => new Promise(r => setTimeout(r, ms))
let ver; for (let i = 0; i < 40 && !ver; i++) { await wait(250); try { ver = await (await fetch('http://127.0.0.1:9333/json/version')).json() } catch {} }
const tgt = (await (await fetch('http://127.0.0.1:9333/json/list')).json()).find(t => t.type === 'page')
const ws = new WebSocket(tgt.webSocketDebuggerUrl); await new Promise(r => ws.onopen = r)
let id = 0; const pending = new Map(); const logs = []
ws.onmessage = (m) => { const d = JSON.parse(m.data); if (d.id && pending.has(d.id)) { pending.get(d.id)(d); pending.delete(d.id) } else if (d.method === 'Runtime.consoleAPICalled') logs.push(d.params.args.map(a => a.value).join(' ')) }
const send = (method, params = {}) => new Promise(r => { const i = ++id; pending.set(i, r); ws.send(JSON.stringify({ id: i, method, params })) })
const ev = async (expr) => {
  const r = await send('Runtime.evaluate', { expression: expr, returnByValue: true, awaitPromise: true })
  if (r.result?.exceptionDetails) return { error: String(r.result.exceptionDetails.exception?.description ?? r.result.exceptionDetails.text).split('\n')[0] }
  return r.result?.result?.value
}
const shot = async (name) => { const r = await send('Page.captureScreenshot', { format: 'png', captureBeyondViewport: false }); fs.writeFileSync(`${out}/${name}.png`, Buffer.from(r.result.data, 'base64')) }
const key = async (k, code, vk) => { await send('Input.dispatchKeyEvent', { type: 'keyDown', key: k, code, windowsVirtualKeyCode: vk, ...(k === 'Enter' ? { text: '\r' } : {}) }); await send('Input.dispatchKeyEvent', { type: 'keyUp', key: k, code, windowsVirtualKeyCode: vk }) }
await send('Page.enable'); await send('Runtime.enable')
const report = {}
for (const w of [375, 768, 1280]) {
  await send('Emulation.setDeviceMetricsOverride', { width: w, height: 900, deviceScaleFactor: 1, mobile: w < 600 })
  await send('Page.navigate', { url: 'http://localhost:5381/' }); await wait(2500)
  const m = await ev(`(() => { const t = document.querySelector('[data-testid=voted-filter] .dropdown-trigger'); const b = t.getBoundingClientRect(); const bar = document.querySelector('.filter-bar').getBoundingClientRect();
    const sels = [...document.querySelectorAll('.filter-bar select')].map(s => { const r = s.getBoundingClientRect(); return [Math.round(r.width), Math.round(r.height)] });
    return { scrollW: document.documentElement.scrollWidth, innerW: innerWidth, trigger: [Math.round(b.x), Math.round(b.y), Math.round(b.width), Math.round(b.height)], insideBar: b.right <= bar.right + 0.5 && b.left >= bar.left - 0.5, ariaLabel: t.getAttribute('aria-label'), selects: sels } })()`)
  await shot(`w${w}-closed`)
  // keyboard: focus trigger, open with Enter, move down, choose with Enter
  await ev(`document.querySelector('[data-testid=voted-filter] .dropdown-trigger').focus()`)
  await key('Enter', 'Enter', 13); await wait(300)
  const open = await ev(`(() => { const l = document.querySelector('[data-testid=voted-filter] [role=listbox]'); if (!l) return null; const r = l.getBoundingClientRect(); return { label: l.getAttribute('aria-label'), box: [Math.round(r.x), Math.round(r.y), Math.round(r.width), Math.round(r.height)], options: [...l.querySelectorAll('[role=option]')].map(o => o.textContent.trim()), focusInList: l.contains(document.activeElement) || document.activeElement === l, scrollW: document.documentElement.scrollWidth } })()`)
  await shot(`w${w}-open`)
  await key('ArrowDown', 'ArrowDown', 40); await key('ArrowDown', 'ArrowDown', 40); await key('Enter', 'Enter', 13); await wait(300)
  const after = await ev(`({ calls: (window.__routerCalls || []).map(c => c[1]), triggerText: document.querySelector('[data-testid=voted-filter] .dropdown-trigger').textContent.trim(), listOpen: !!document.querySelector('[data-testid=voted-filter] [role=listbox]') })`)
  report[w] = { ...m, open, after }
}
// preselection from the server
await send('Emulation.setDeviceMetricsOverride', { width: 1280, height: 900, deviceScaleFactor: 1, mobile: false })
await send('Page.navigate', { url: 'http://localhost:5381/?voted=not_voted' }); await wait(2500)
report.preselected = await ev(`document.querySelector('[data-testid=voted-filter] .dropdown-trigger').textContent.trim()`)
await shot('w1280-preselected-not-voted')
report.console = logs
fs.writeFileSync(`${out}/report.json`, JSON.stringify(report, null, 2))
ws.close(); chrome.kill()
console.log(JSON.stringify(report, null, 1))
