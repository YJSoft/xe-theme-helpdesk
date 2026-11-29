import { readFile, writeFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import postcss from 'postcss';

const root = fileURLToPath(new URL('..', import.meta.url));
const theme = 'helpdesk';
const scope = '.xt-' + theme;
const read = file => readFile(path.join(root, file), 'utf8');

// Keep only the upstream selectors used by our markup and their responsive breakpoints.
function subset(css, matches) {
  const sheet = postcss.parse(css);
  sheet.walkComments(comment => comment.remove());
  sheet.walkRules(rule => {
    const selected = rule.selectors.filter(matches);
    if (!selected.length) return rule.remove();
    rule.selectors = selected.map(selector => scope + ' ' + selector.trim());
  });
  sheet.walkAtRules(at => { if (!at.nodes || !at.nodes.length) at.remove(); });
  return sheet.toString();
}

const { compile } = await import('@tailwindcss/node');
const candidate = await compile('@tailwind utilities;', { base: root, onDependency() {} });
const framework = subset(candidate.build(['flex', 'items-center', 'justify-between']), s => /^\.(flex|items-center|justify-between)$/.test(s));

const common = await read('src/base.css');
const design = await read('src/design.css');
const tokens = await read('src/tokens.css');
const stampEnd = design.indexOf('*/', design.indexOf('*/') + 2) + 2;
const stamp = design.slice(0, stampEnd);
const componentDesign = design.slice(stampEnd);
const components = ['layouts/' + theme, ...['board', 'member', 'communication'].map(m => 'modules/' + m + '/skins/' + theme)];
for (const component of components) {
  const board = component.includes('/board/');
  // The other components have no framework markup and can be installed individually.
  await writeFile(path.join(root, component, 'theme.css'), stamp + '\n' + tokens + '\n' + (board ? framework + '\n' : '') + common + '\n' + componentDesign);
}
