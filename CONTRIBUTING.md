# Contributing to cPanel Cron Job Helper

First off, thank you for considering contributing to cPanel Cron Job Helper! 🎉

## 📋 Table of Contents

- [Code of Conduct](#code-of-conduct)
- [How Can I Contribute?](#how-can-i-contribute)
- [Development Setup](#development-setup)
- [Coding Guidelines](#coding-guidelines)
- [Commit Guidelines](#commit-guidelines)
- [Pull Request Process](#pull-request-process)

## Code of Conduct

This project and everyone participating in it is governed by respect and professionalism. Please be kind and constructive in your communications.

## How Can I Contribute?

### 🐛 Reporting Bugs

Before creating bug reports, please check existing issues to avoid duplicates.

**When reporting bugs, include:**
- Clear and descriptive title
- Steps to reproduce the issue
- Expected behavior vs actual behavior
- Screenshots (if applicable)
- Server environment (PHP version, hosting provider, etc.)

### 💡 Suggesting Enhancements

Enhancement suggestions are welcome! Please provide:
- Clear description of the feature
- Why this enhancement would be useful
- Possible implementation approach (optional)

### 🔨 Code Contributions

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/AmazingFeature
   ```
3. **Make your changes**
4. **Test thoroughly**
5. **Commit with clear messages**
   ```bash
   git commit -m 'Add some AmazingFeature'
   ```
6. **Push to your fork**
   ```bash
   git push origin feature/AmazingFeature
   ```
7. **Open a Pull Request**

## Development Setup

### Prerequisites

- PHP 7.4+ for testing
- A local web server (Apache, Nginx, or PHP built-in server)
- Git for version control

### Local Development

```bash
# Clone your fork
git clone https://github.com/YOUR_USERNAME/cpanel-cron-helper.git

# Navigate to directory
cd cpanel-cron-helper

# Test with PHP built-in server
php -S localhost:8000

# Access at http://localhost:8000/check-server-info.php
```

## Coding Guidelines

### PHP Style

- Follow PSR-12 coding standards
- Use meaningful variable and function names
- Add comments for complex logic
- Keep functions small and focused

### HTML/CSS Style

- Use semantic HTML5 elements
- Maintain responsive design principles
- Keep CSS organized and commented
- Use consistent indentation (4 spaces)

### JavaScript Style

- Use ES6+ features where appropriate
- Add comments for complex logic
- Handle errors gracefully
- Test browser compatibility

## Commit Guidelines

### Commit Message Format

```
<type>: <subject>

<body>

<footer>
```

### Types

- **feat**: New feature
- **fix**: Bug fix
- **docs**: Documentation changes
- **style**: Code style changes (formatting, no logic change)
- **refactor**: Code refactoring
- **test**: Adding tests
- **chore**: Maintenance tasks

### Examples

```bash
feat: Add dark mode theme support

- Added CSS variables for theme switching
- Implemented toggle button
- Saved user preference to localStorage

Closes #123
```

```bash
fix: Correct PHP path detection on cPanel EA-PHP

- Fixed regex pattern for EA-PHP paths
- Added additional common paths
- Updated documentation

Fixes #45
```

## Pull Request Process

### Before Submitting

- [ ] Code follows project style guidelines
- [ ] All tests pass
- [ ] Documentation is updated
- [ ] Commits follow commit message guidelines
- [ ] Branch is up to date with main

### PR Description Template

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Documentation update
- [ ] Code refactoring

## Testing
Describe testing performed

## Screenshots (if applicable)

## Checklist
- [ ] Code follows style guidelines
- [ ] Self-review completed
- [ ] Comments added for complex code
- [ ] Documentation updated
- [ ] No new warnings introduced
```

### Review Process

1. Maintainer will review your PR
2. Feedback may be provided for improvements
3. Make requested changes if needed
4. Once approved, PR will be merged

## Questions?

Feel free to:
- Open an issue for questions
- Reach out via [email](mailto:your-email@example.com)
- Connect on [LinkedIn](https://linkedin.com/in/trisindopanji)

---

**Thank you for contributing! 🙏**
