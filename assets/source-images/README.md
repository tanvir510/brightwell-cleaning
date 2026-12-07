# Source photographs

Drop licensed photographs in here. **This is the only step needed to replace a
placeholder** — nothing in the theme, the patterns or the database refers to a
placeholder by name.

Name each file after the slot it fills, then run:

```bash
./scripts/50-media.sh
```

A real photograph always beats the placeholder of the same name.

## The slots

| File name | Where it appears | Shape |
|---|---|---|
| `hero` | Home page hero | 4:3, 2000px wide or more |
| `regular-hero` | Regular cleaning page hero | 16:9 |
| `deep-hero` | Deep and one-off cleaning hero | 16:9 |
| `end-of-tenancy-hero` | End of tenancy hero | 16:9 |
| `carpet-hero` | Carpet and upholstery hero | 16:9 |
| `after-builders-hero` | After builders hero | 16:9 |
| `ironing-hero` | Ironing page hero | 16:9 |
| `windows-hero` | Window cleaning hero | 16:9 |
| `garden-hero` | Gardening page hero | 16:9 |
| `regular`, `deep`, `end-of-tenancy`, `carpet`, `after-builders`, `ironing`, `windows`, `garden` | Service cards on the home page | 3:2 |
| `before`, `after` | The before/after slider — **the same view of the same room** | 3:2 |
| `map` | The areas map | 4:3 |
| `team` | About page | 16:10 |

Any of `.jpg`, `.jpeg`, `.png` or `.webp`. The build never enlarges a
photograph past the pixels it has, so supply the largest you are licensed for —
2000px wide is the widest rendition the site serves.

## Before you add anything

- **Check the licence covers commercial use on a website**, and keep a copy of
  it. Record what you used where, in `TODO-before-launch.md`.
- **Get written permission from anyone recognisable in a photograph**, and from
  the homeowner for any interior. A photograph of someone's kitchen is personal
  data about them.
- **Describe each one** in the `ALT` table at the top of
  `scripts/make-images.mjs`. The build fails if a slot has no entry, which is
  deliberate: an image with no alt text is an accident, and a decorative image
  gets an explicit empty string rather than being forgotten.

Files in this folder are the originals and are not served to anyone. The site
serves the WebP renditions in `theme/brightwell/assets/img/built/`.
