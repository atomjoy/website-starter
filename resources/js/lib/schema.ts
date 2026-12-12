export const breadcrumbs = `{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Home",
      "item": "https://example.com"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Blog",
      "item": "https://example.com"
    },
    {
      "@type": "ListItem",
      "position": 3,
      "name": "Category Name",
      "item": "https://example.com"
    },
    {
      "@type": "ListItem",
      "position": 4,
      "name": "Your Blog Article Title"
    }
  ]
}`

export const schema = `{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebSite",
      "@id": "https://example.com",
      "url": "https://example.com",
      "name": "Nazwa Strony lub Marki",
      "description": "Krótki opis tego, czym zajmuje się Twoja witryna lub blog.",
      "inLanguage": "pl-PL",
      "publisher": {
        "@id": "https://example.com"
      },
      "potentialAction": {
        "@type": "SearchAction",
        "target": {
          "@type": "EntryPoint",
          "urlTemplate": "https://example.com{search_term_string}"
        },
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://example.com",
      "url": "https://example.com",
      "name": "Tytuł strony głównej (zgodny z tagiem title)",
      "description": "Opis strony głównej (zgodny z meta description).",
      "isPartOf": {
        "@id": "https://example.com"
      },
      "about": {
        "@id": "https://example.com"
      },
      "inLanguage": "pl-PL"
    },
    {
      "@type": "Organization",
      "@id": "https://example.com",
      "name": "Nazwa Firmy lub Marki",
      "url": "https://example.com",
      "logo": {
        "@type": "ImageObject",
        "@id": "https://example.com",
        "url": "https://example.com",
        "contentUrl": "https://example.com",
        "caption": "Nazwa Firmy lub Marki"
      }
    }
  ]
}`