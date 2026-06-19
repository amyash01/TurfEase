"use client"

import { Button } from "@/components/ui/button"
import { Badge } from "@/components/ui/badge"
import { Card, CardContent } from "@/components/ui/card"
import { Trophy, Users, Calendar, IndianRupee } from "lucide-react"

const tournaments = [
  {
    id: 1,
    name: "Pune District Cricket Cup",
    sport: "Cricket",
    date: "Feb 15-20, 2026",
    entryFee: 2500,
    prizePool: 100000,
    teams: 16,
    spotsLeft: 4,
    featured: true,
  },
  {
    id: 2,
    name: "Midnight Football League",
    sport: "Football",
    date: "Feb 28 - Mar 10, 2026",
    entryFee: 3000,
    prizePool: 75000,
    teams: 12,
    spotsLeft: 2,
    featured: false,
  },
  {
    id: 3,
    name: "Corporate Badminton Championship",
    sport: "Badminton",
    date: "Mar 5-7, 2026",
    entryFee: 1000,
    prizePool: 50000,
    teams: 32,
    spotsLeft: 8,
    featured: false,
  },
]

export function Tournaments() {
  return (
    <section id="tournaments" className="bg-secondary/30 py-20">
      <div className="container mx-auto px-4">
        {/* Header */}
        <div className="mb-12 text-center">
          <Badge className="mb-4 bg-primary/20 text-primary hover:bg-primary/30">
            <Trophy className="mr-1 h-3 w-3" />
            Compete & Win
          </Badge>
          <h2 className="text-3xl font-bold tracking-tight text-foreground md:text-4xl">
            Upcoming <span className="text-primary">Pune Leagues</span>
          </h2>
          <p className="mx-auto mt-4 max-w-2xl text-muted-foreground">
            Register your team for exciting tournaments and compete for glory and amazing prizes
          </p>
        </div>

        {/* Tournament Cards */}
        <div className="space-y-4">
          {tournaments.map((tournament) => (
            <Card
              key={tournament.id}
              className={`overflow-hidden border-border/50 bg-card transition-all duration-300 hover:border-primary/50 ${
                tournament.featured ? "ring-1 ring-primary/50" : ""
              }`}
            >
              <CardContent className="p-0">
                <div className="flex flex-col gap-4 p-6 md:flex-row md:items-center md:justify-between">
                  {/* Left Section */}
                  <div className="flex items-start gap-4">
                    {/* Sport Icon */}
                    <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-primary/20">
                      <Trophy className="h-7 w-7 text-primary" />
                    </div>
                    
                    <div>
                      <div className="mb-1 flex items-center gap-2">
                        <h3 className="text-lg font-semibold text-foreground">{tournament.name}</h3>
                        {tournament.featured && (
                          <Badge className="bg-primary text-primary-foreground">Featured</Badge>
                        )}
                      </div>
                      <div className="flex flex-wrap items-center gap-4 text-sm text-muted-foreground">
                        <span className="flex items-center gap-1">
                          <Badge variant="outline" className="border-border bg-transparent text-foreground">{tournament.sport}</Badge>
                        </span>
                        <span className="flex items-center gap-1">
                          <Calendar className="h-4 w-4" />
                          {tournament.date}
                        </span>
                        <span className="flex items-center gap-1">
                          <Users className="h-4 w-4" />
                          {tournament.teams} teams ({tournament.spotsLeft} spots left)
                        </span>
                      </div>
                    </div>
                  </div>

                  {/* Right Section */}
                  <div className="flex flex-wrap items-center gap-6">
                    {/* Entry Fee */}
                    <div className="text-center">
                      <div className="text-xs text-muted-foreground">Entry Fee</div>
                      <div className="flex items-center text-lg font-semibold text-foreground">
                        <IndianRupee className="h-4 w-4" />
                        {tournament.entryFee.toLocaleString()}
                      </div>
                    </div>

                    {/* Prize Pool */}
                    <div className="text-center">
                      <div className="text-xs text-muted-foreground">Prize Pool</div>
                      <div className="flex items-center text-lg font-semibold text-primary">
                        <IndianRupee className="h-4 w-4" />
                        {tournament.prizePool.toLocaleString()}
                      </div>
                    </div>

                    {/* CTA */}
                    <Button className="bg-primary text-primary-foreground hover:bg-primary/90">
                      Register Team
                    </Button>
                  </div>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* View All Link */}
        <div className="mt-8 text-center">
          <Button variant="outline" className="border-border bg-transparent text-foreground hover:bg-secondary hover:text-foreground">
            View All Tournaments
          </Button>
        </div>
      </div>
    </section>
  )
}
