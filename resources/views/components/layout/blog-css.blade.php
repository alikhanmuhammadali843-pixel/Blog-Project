 <style>
  /* Base Setup & Custom Scrollbar */
  :root {
    --bg-color: #fbfbfb;
    --card-bg: #ffffff;
    --text-primary: #191919;
    --text-secondary: #6b6b6b;
    --border-color: #ececec;
    --accent-color: #242424;
  }

  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
  }

  html {
    scroll-behavior: smooth;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
    background-color: var(--bg-color);
    color: var(--text-primary);
    -webkit-font-smoothing: antialiased;
  }

  /* Custom Vertical Scrollbar */
  ::-webkit-scrollbar {
    width: 8px;
  }
  ::-webkit-scrollbar-track {
    background: var(--bg-color);
  }
  ::-webkit-scrollbar-thumb {
    background: #e0e0e0;
    border-radius: 4px;
  }
  ::-webkit-scrollbar-thumb:hover {
    background: #cccccc;
  }

  /* Section Layout Container */
  .blog-section {
    max-width: 680px;
    margin: 0 auto;
    padding: 60px 20px;
    display: flex;
    flex-direction: column;
    gap: 48px;
  }

  .section-title {
    font-family: Georgia, Cambria, "Times New Roman", Times, serif;
    font-size: 1.75rem;
    font-weight: 700;
    letter-spacing: -0.02em;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-color);
    color: var(--text-primary);
    margin-bottom: 12px;
  }

  /* Editorial Blog Card Structure */
  .blog-card {
    display: flex;
    flex-direction: column-reverse;
    gap: 24px;
    padding-bottom: 48px;
    border-bottom: 1px solid var(--border-color);
    background: var(--card-bg);
  }

  @media (min-width: 550px) {
    .blog-card {
      flex-direction: row;
      justify-content: space-between;
      align-items: flex-start;
    }
  }

  /* Left Side: Content Hierarchy */
  .blog-content-left {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  /* Author & Meta Row */
  .blog-meta-top {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: var(--text-primary);
    margin-bottom: 10px;
    font-weight: 500;
  }

  .author-name {
    font-weight: 600;
  }

  .meta-divider {
    color: var(--text-secondary);
  }

  .published-date {
    color: var(--text-secondary);
  }

  /* Title Link & Typography */
  .blog-title-link {
    text-decoration: none;
    color: inherit;
  }

  .blog-title {
    font-family: Georgia, Cambria, "Times New Roman", Times, serif;
    font-size: 1.35rem;
    line-height: 1.3;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
    transition: color 0.15s ease;
    letter-spacing: -0.01em;
  }

  .blog-title-link:hover .blog-title {
    color: var(--text-secondary);
  }

  /* Paragraph Snippet */
  .blog-excerpt {
    font-family: Georgia, Cambria, "Times New Roman", Times, serif;
    font-size: 0.95rem;
    line-height: 1.5;
    color: var(--text-secondary);
    margin-bottom: 24px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  /* Bottom Row: Category Tag */
  .blog-meta-bottom {
    display: flex;
    align-items: center;
  }

  .category-tag {
    font-size: 0.75rem;
    background-color: #f2f2f2;
    color: var(--text-secondary);
    padding: 4px 10px;
    border-radius: 100px;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease;
  }

  .category-tag:hover {
    background-color: var(--accent-color);
    color: #ffffff;
  }

  /* Right Side: Minimal Editorial Image Frame */
  .blog-image-wrapper {
    width: 100%;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    border: 1px solid var(--border-color);
    background-color: #f2f2f2;
  }

  @media (min-width: 550px) {
    .blog-image-wrapper {
      width: 160px;
      height: 105px;
      aspect-ratio: auto;
      flex-shrink: 0;
    }
  }

  .blog-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.95;
    transition: opacity 0.2s ease;
  }

  .blog-card:hover .blog-img {
    opacity: 1;
  }
</style>

