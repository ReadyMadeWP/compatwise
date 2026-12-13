# Contributing to Compatwise

Thanks for helping. Compatwise is a free WordPress plugin, and this repository is the plugin itself.

## Questions and support

Once the plugin is listed, ask usage questions in its WordPress.org support forum. Use GitHub issues for confirmed bugs and feature ideas.

## Reporting a bug

Open an issue with:

- WordPress, PHP and Compatwise versions
- Your theme and any page builder
- What you did, what happened and what you expected

Never paste passwords, keys or private content.

## Pull requests

1. Create a branch from `main`.
2. Keep each pull request to one change, and explain why it is needed.
3. Follow the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/). Escape output, sanitise input, check capabilities and nonces.
4. Keep the WordPress.org rules in mind: no calls to outside services unless they are listed in `readme.txt` and the user agrees, no tracking, no admin notices outside the plugin's own screen.
5. Test on a clean site. WordPress Playground is the quickest way:

```bash
npx @wp-playground/cli@latest server --mount=.:/wordpress/wp-content/plugins/compatwise --login --blueprint=.github/dev-blueprint.json
```

6. Run `bash bin/presubmit/run.sh` and fix every error and warning before you open the pull request.

By contributing you agree that your work is licensed under GPLv2 or later.
