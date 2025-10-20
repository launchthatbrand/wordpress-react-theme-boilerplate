import { AnimatePresence, motion } from "framer-motion";
import {
  Breadcrumb,
  BreadcrumbItem,
  BreadcrumbLink,
  BreadcrumbList,
  BreadcrumbPage,
  BreadcrumbSeparator,
} from "@/components/ui/breadcrumb";
import { Navigate, Route, Routes, useLocation } from "react-router-dom";
import React, { Suspense } from "react";
import { SidebarInset, SidebarProvider, SidebarTrigger } from "@/components/ui/sidebar";

import { AppSidebar } from "@/components/app-sidebar";
import DashboardLayoutFull from "./layouts/DashboardLayoutFull";
import DashboardLayoutSidebar from "./layouts/DashboardLayoutSidebar";
import LoadingSpinner from "@/components/ui/loading-spinner";
import { Separator } from "@/components/ui/separator";

const Overview = React.lazy(() => import("./routes/Overview"));
const Profile = React.lazy(() => import("./routes/Profile"));
const Settings = React.lazy(() => import("./routes/Settings"));

export default function App() {
  const location = useLocation();
  const config = window.dashboardConfig || {};

  // Choose layout based on WordPress template
  const Layout = config.layout === "full" ? DashboardLayoutFull : DashboardLayoutSidebar;
  // return <div className="flex h-full min-h-full flex-1 bg-red-500">TEST</div>;
  return (
    // <Layout>
    //   <Suspense fallback={<LoadingSpinner />}>
    //     <AnimatePresence mode="wait">
    //       <motion.div
    //         key={location.pathname}
    //         initial={{ opacity: 0, y: 10 }}
    //         animate={{ opacity: 1, y: 0 }}
    //         exit={{ opacity: 0, y: -10 }}
    //         transition={{ duration: 0.2 }}
    //       >
    //         <Routes location={location}>
    //           <Route path="/" element={<Navigate to="/overview" replace />} />
    //           <Route path="/overview" element={<Overview />} />
    //           <Route path="/profile" element={<Profile />} />
    //           <Route path="/settings" element={<Settings />} />
    //           <Route path="*" element={<div>404 Not Found</div>} />
    //         </Routes>
    //       </motion.div>
    //     </AnimatePresence>
    //   </Suspense>
    // </Layout>
    <SidebarProvider className="flex h-full min-h-full flex-1">
      {/* <AppSidebar style={{ paddingTop: "var(--wp-admin--admin-bar--height, 0px)" }} /> */}
      <AppSidebar style={{ paddingTop: "var(--wp-admin--admin-bar--height, 0px)" }} />
      <SidebarInset>
        <header className="flex h-16 shrink-0 items-center gap-2">
          <div className="flex items-center gap-2 px-4">
            <SidebarTrigger className="-ml-1" />
            <Separator orientation="vertical" className="mr-2 data-[orientation=vertical]:h-4" />
            <Breadcrumb>
              <BreadcrumbList>
                <BreadcrumbItem className="hidden md:block">
                  <BreadcrumbLink href="#">Building Your Application</BreadcrumbLink>
                </BreadcrumbItem>
                <BreadcrumbSeparator className="hidden md:block" />
                <BreadcrumbItem>
                  <BreadcrumbPage>Data Fetching</BreadcrumbPage>
                </BreadcrumbItem>
              </BreadcrumbList>
            </Breadcrumb>
          </div>
        </header>
        <div className="flex flex-1 flex-col gap-4 p-4 pt-0">
          <div className="grid auto-rows-min gap-4 md:grid-cols-3">
            <div className="aspect-video rounded-xl bg-muted/50" />
            <div className="aspect-video rounded-xl bg-muted/50" />
            <div className="aspect-video rounded-xl bg-muted/50" />
          </div>
          <div className="min-h-[100vh] flex-1 rounded-xl bg-muted/50 md:min-h-min" />
        </div>
      </SidebarInset>
    </SidebarProvider>
  );
}
