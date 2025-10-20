import { LayoutDashboard, LogOut, Menu, Settings, User, X } from "lucide-react";
import { Link, useLocation } from "react-router-dom";

import { useState } from "react";

/**
 * Dashboard Layout with Sidebar
 * Left sidebar navigation with main content area
 */
export default function DashboardLayoutSidebar({ children }) {
  const location = useLocation();
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
  const userData = window.themeBoilerplateData?.user || {};

  const navItems = [
    { path: "/overview", label: "Overview", icon: LayoutDashboard },
    { path: "/profile", label: "Profile", icon: User },
    { path: "/settings", label: "Settings", icon: Settings },
  ];

  return (
    <div
      className="flex h-screen bg-gray-50"
      style={{ paddingTop: "var(--wp-admin--admin-bar--height, 0px)" }}
    >
      {/* Sidebar - Desktop */}
      <aside className="hidden border-r bg-white md:flex md:w-64 md:flex-col">
        <div className="flex h-16 items-center border-b px-6">
          <h1 className="text-xl font-bold">Dashboard</h1>
        </div>

        <nav className="flex-1 space-y-1 p-4">
          {navItems.map((item) => {
            const Icon = item.icon;
            const isActive = location.pathname === item.path;
            return (
              <Link
                key={item.path}
                to={item.path}
                className={`flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors ${
                  isActive ? "bg-blue-50 text-blue-600" : "text-gray-700 hover:bg-gray-100"
                }`}
              >
                <Icon className="h-5 w-5" />
                {item.label}
              </Link>
            );
          })}
        </nav>

        {/* User Info & Logout */}
        <div className="border-t p-4">
          <div className="mb-3 flex items-center gap-3">
            {userData.avatar && (
              <img src={userData.avatar} alt={userData.name} className="h-10 w-10 rounded-full" />
            )}
            <div className="flex-1 overflow-hidden">
              <p className="truncate text-sm font-medium">{userData.name}</p>
              <p className="truncate text-xs text-gray-500">{userData.email}</p>
            </div>
          </div>
          <a
            href={window.themeBoilerplateData?.logoutUrl || "/wp-login.php?action=logout"}
            className="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50"
          >
            <LogOut className="h-4 w-4" />
            Logout
          </a>
        </div>
      </aside>

      {/* Mobile Header */}
      <div className="fixed left-0 right-0 top-0 z-50 flex h-16 items-center justify-between border-b bg-white px-4 md:hidden">
        <h1 className="text-xl font-bold">Dashboard</h1>
        <button
          onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
          className="rounded-lg p-2 hover:bg-gray-100"
        >
          {isMobileMenuOpen ? <X className="h-6 w-6" /> : <Menu className="h-6 w-6" />}
        </button>
      </div>

      {/* Mobile Menu */}
      {isMobileMenuOpen && (
        <div className="fixed inset-0 z-40 bg-white pt-16 md:hidden">
          <nav className="space-y-1 p-4">
            {navItems.map((item) => {
              const Icon = item.icon;
              const isActive = location.pathname === item.path;
              return (
                <Link
                  key={item.path}
                  to={item.path}
                  onClick={() => setIsMobileMenuOpen(false)}
                  className={`flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors ${
                    isActive ? "bg-blue-50 text-blue-600" : "text-gray-700 hover:bg-gray-100"
                  }`}
                >
                  <Icon className="h-5 w-5" />
                  {item.label}
                </Link>
              );
            })}
          </nav>

          <div className="absolute bottom-0 left-0 right-0 border-t bg-white p-4">
            <div className="mb-3 flex items-center gap-3">
              {userData.avatar && (
                <img src={userData.avatar} alt={userData.name} className="h-10 w-10 rounded-full" />
              )}
              <div className="flex-1 overflow-hidden">
                <p className="truncate text-sm font-medium">{userData.name}</p>
                <p className="truncate text-xs text-gray-500">{userData.email}</p>
              </div>
            </div>
            <a
              href={window.themeBoilerplateData?.logoutUrl || "/wp-login.php?action=logout"}
              className="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition-colors hover:bg-red-50"
            >
              <LogOut className="h-4 w-4" />
              Logout
            </a>
          </div>
        </div>
      )}

      {/* Main Content */}
      <main className="flex-1 overflow-auto pt-16 md:pt-0">
        <div className="container mx-auto max-w-7xl p-6">{children}</div>
      </main>
    </div>
  );
}
