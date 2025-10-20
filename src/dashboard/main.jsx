import "./index.css";

import { QueryClient, QueryClientProvider } from "@tanstack/react-query";

import App from "./App";
import { BrowserRouter } from "react-router-dom";
import React from "react";
import ReactDOM from "react-dom/client";

const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      staleTime: 5 * 60 * 1000,
      cacheTime: 10 * 60 * 1000,
    },
  },
});

const container = document.getElementById("dashboard-root");

if (container) {
  const config = {
    template: container.getAttribute("data-template"),
    layout: container.getAttribute("data-layout"),
    pageId: container.getAttribute("data-page-id"),
    pageSlug: container.getAttribute("data-page-slug"),
  };

  window.dashboardConfig = config;

  // Use BrowserRouter with basename for clean URLs
  // WordPress rewrite rules handle routing sub-paths back to the page
  const basename = `/${config.pageSlug}`;

  ReactDOM.createRoot(container).render(
    <React.StrictMode>
      <QueryClientProvider client={queryClient}>
        <BrowserRouter basename={basename}>
          <App />
        </BrowserRouter>
      </QueryClientProvider>
    </React.StrictMode>
  );
}
