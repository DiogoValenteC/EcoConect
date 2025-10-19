// resources/js/twind.js
import { twind, cssom, observe } from '@twind/core'
import presetTailwind from '@twind/preset-tailwind'
import presetAutoprefix from '@twind/preset-autoprefix'

// Config inline — não importa nada da raiz
const config = {
  darkMode: 'class',
  presets: [presetTailwind(), presetAutoprefix()],
  theme: {
    extend: {
      colors: { brand: { DEFAULT: '#16a34a' } },
      boxShadow: {
        soft:
          '0 10px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)',
      },
    },
  },
}

const sheet = cssom()
export const tw = twind(config, sheet)
observe(tw, document.documentElement)

export function toggleDark() {
  document.documentElement.classList.toggle('dark')
}
