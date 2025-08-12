# Git Crash Course for Your Team Project

### 1. **Clone the Repo (for new teammates)**

Get the remote repo to your local machine:

```bash
git clone https://github.com/your-username/your-repo.git
cd your-repo
```

---

### 2. **Basic Workflow for Everyone**

**A. Always start by pulling latest changes:**

```bash
git pull origin main
```

*(replace `main` with your branch if different)*

---

**B. Make your changes locally**

Edit files as needed.

---

**C. Stage your changes:**

```bash
git add .
```

(or add specific files: `git add filename`)

---

**D. Commit your changes:**

```bash
git commit -m "Clear, descriptive message about what you changed"
```

---

**E. Push your commits to GitHub:**

```bash
git push origin main
```

---

### 3. **Handling Conflicts**

If `git pull` reports conflicts:

* Git will mark files with conflict markers `<<<<<<<`, `=======`, `>>>>>>>`.
* Open those files, fix conflicts manually by choosing the correct code.
* Then stage and commit the resolved files:

```bash
git add conflicted-file
git commit -m "Resolved merge conflict in conflicted-file"
```

---

### 4. **Branching (Optional but recommended for teamwork)**

* Create a new branch for your feature or fix:

```bash
git checkout -b feature-branch-name
```

* Work on your branch, commit, push it:

```bash
git push -u origin feature-branch-name
```

* Open a **Pull Request (PR)** on GitHub to review and merge your feature branch back to main.

---

### 5. **Best Practices**

* **Pull before you push** to minimize conflicts (`git pull origin main`)
* Commit often with **clear messages** (e.g. “Fix login bug”)
* Don’t commit large unrelated changes together
* Use **branches** for features or fixes if possible
* Review PRs carefully before merging on GitHub

---

### 6. **Undoing mistakes**

* Undo unstaged changes:

```bash
git checkout -- filename
```

* Undo last commit but keep changes staged:

```bash
git reset --soft HEAD~1
```

* Undo last commit and discard changes:

```bash
git reset --hard HEAD~1
```

---

### 7. **Useful commands**

| Command                    | What it does                        |
| -------------------------- | ----------------------------------- |
| `git status`               | Shows current repo status           |
| `git log --oneline`        | Shows commit history                |
| `git diff`                 | Shows changes made but not staged   |
| `git branch`               | Lists branches                      |
| `git checkout branch-name` | Switches to a branch                |
| `git fetch`                | Updates remote info without merging |
| `git remote -v`            | Shows remote repos                  |

---

If you want, I can create a **one-pager cheat sheet** for your team too!

---

**Do you want me to explain anything in more detail?** Like branching, resolving conflicts, or PR workflows?
