# GitHub Setup Guide

Follow these steps to upload your project to GitHub.

## Step 1: Initialize Git Repository

Open terminal/command prompt in the project root directory and run:

```bash
git init
```

## Step 2: Add All Files

```bash
git add .
```

## Step 3: Create Initial Commit

```bash
git commit -m "Initial commit: React E-commerce application"
```

## Step 4: Create GitHub Repository

1. Go to [GitHub](https://github.com) and sign in
2. Click the "+" icon in the top right
3. Select "New repository"
4. Name it (e.g., `reactecom` or `react-ecommerce`)
5. **Don't** initialize with README, .gitignore, or license (we already have these)
6. Click "Create repository"

## Step 5: Connect Local Repository to GitHub

GitHub will show you commands. Use these (replace `your-username` and `repository-name`):

```bash
git remote add origin https://github.com/your-username/repository-name.git
git branch -M main
git push -u origin main
```

## Step 6: Verify

Refresh your GitHub repository page - you should see all your files!

## Important Notes

✅ **Files that are NOT uploaded (protected by .gitignore):**
- `api/config.php` - Contains database credentials
- `api/uploads/*` - User uploaded files
- `node_modules/` - Dependencies
- `frontend/dist/` - Build files
- `.env` files - Environment variables

✅ **Files that ARE uploaded:**
- `api/config.example.php` - Template for configuration
- All source code
- Documentation files
- `.htaccess` files

## After Uploading

1. **Update README.md** - Replace `your-username` with your actual GitHub username in the clone URL
2. **Add repository description** on GitHub
3. **Add topics/tags** on GitHub (e.g., `react`, `php`, `ecommerce`, `mysql`)
4. **Consider adding:**
   - Repository description
   - Website URL (if deployed)
   - License badge
   - Status badges

## Optional: Add GitHub Actions

You can add CI/CD workflows later for:
- Automated testing
- Code quality checks
- Automatic deployment

## Security Reminder

⚠️ **Before pushing, verify:**
- No database passwords in code
- No API keys exposed
- `config.php` is in `.gitignore`
- No sensitive data in commit history

If you accidentally committed sensitive data:
1. Use `git filter-branch` or BFG Repo-Cleaner
2. Or delete and recreate the repository

## Next Steps

- Set up GitHub Pages (if hosting frontend)
- Add issues template
- Add pull request template
- Enable GitHub Discussions (optional)

Happy coding! 🚀

